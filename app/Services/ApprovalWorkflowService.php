<?php

namespace App\Services;

use App\Enums\ApprovalDecision;
use App\Enums\RequestStatus;
use App\Events\ApprovalDecisionRecorded;
use App\Events\ManpowerRequestFullyApproved;
use App\Events\ManpowerRequestRejected;
use App\Events\ManpowerRequestRevisionRequired;
use App\Exceptions\InvalidWorkflowStateException;
use App\Exceptions\UnauthorizedApprovalException;
use App\Models\ApprovalRecord;
use App\Models\ApprovalStep;
use App\Models\ManpowerRequest;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ApprovalWorkflowService
{
    /**
     * Record an approval decision for the current step of a request.
     * Uses row locking to prevent concurrent duplicate decisions.
     */
    public function recordDecision(
        ManpowerRequest $request,
        User $decidedBy,
        ApprovalDecision $decision,
        ?string $notes = null
    ): ApprovalRecord {
        return DB::transaction(function () use ($request, $decidedBy, $decision, $notes) {
            // Lock the request row for the duration of the decision
            $locked = ManpowerRequest::query()
                ->whereKey($request->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $step = $this->getCurrentStep($locked);
            $this->validateApprovalPermission($locked, $decidedBy, $step);
            $this->validateApprovalSequence($locked, $step);

            $record = ApprovalRecord::create([
                'manpower_request_id' => $locked->id,
                'approval_step_id' => $step->id,
                'decided_by' => $decidedBy->id,
                'decision' => $decision,
                'notes' => $notes,
                'decided_at' => now(),
            ]);

            $this->advanceStatus($locked, $decision, $step);

            // Dispatch events (inside transaction: on commit)
            $fresh = $locked->fresh();
            event(new ApprovalDecisionRecorded($fresh, $record));

            if ($decision === ApprovalDecision::Approved && $step->step_order >= $this->getFinalStepOrder()) {
                event(new ManpowerRequestFullyApproved($fresh));
            }

            if ($decision === ApprovalDecision::Rejected) {
                event(new ManpowerRequestRejected($fresh, $notes));
            }

            if ($decision === ApprovalDecision::RevisionRequired) {
                event(new ManpowerRequestRevisionRequired($fresh, $record));
            }

            return $record;
        });
    }

    public function approve(ManpowerRequest $request, User $decidedBy, ?string $notes = null): ApprovalRecord
    {
        return $this->recordDecision($request, $decidedBy, ApprovalDecision::Approved, $notes);
    }

    public function reject(ManpowerRequest $request, User $decidedBy, string $notes): ApprovalRecord
    {
        if (trim($notes) === '') {
            throw new InvalidWorkflowStateException('Catatan wajib diisi saat menolak pengajuan.');
        }

        return $this->recordDecision($request, $decidedBy, ApprovalDecision::Rejected, $notes);
    }

    public function requestRevision(ManpowerRequest $request, User $decidedBy, string $notes): ApprovalRecord
    {
        if (trim($notes) === '') {
            throw new InvalidWorkflowStateException('Catatan wajib diisi saat meminta revisi.');
        }

        return $this->recordDecision($request, $decidedBy, ApprovalDecision::RevisionRequired, $notes);
    }

    /**
     * Only a user with the role bound to the current step may decide.
     */
    public function validateApprovalPermission(ManpowerRequest $request, User $user, ?ApprovalStep $step = null): void
    {
        $step ??= $this->getCurrentStep($request);

        // Use qualified column name to avoid ambiguity in SQLite/MySQL JOIN
        if (! $user->roles()->where('roles.id', $step->role_id)->exists()) {
            throw new UnauthorizedApprovalException(
                "Tahap {$step->step_name} hanya dapat diputuskan oleh role {$step->role->display_name}."
            );
        }
    }

    /**
     * The request must currently be waiting for this exact step, and not already decided/terminal.
     */
    public function validateApprovalSequence(ManpowerRequest $request, ApprovalStep $step): void
    {
        if ($request->status->isTerminal()) {
            throw new InvalidWorkflowStateException(
                "Pengajuan sudah berstatus {$request->status->label()} dan tidak dapat diproses lagi."
            );
        }

        $expected = RequestStatus::pendingForStep($step->step_order);

        if ($request->status !== $expected) {
            throw new InvalidWorkflowStateException(
                "Tahap ini belum atau tidak lagi aktif. Status saat ini: {$request->status->label()}."
            );
        }
    }

    /**
     * Full approval history for a request (append-only, never purged on revision).
     */
    public function getApprovalHistory(ManpowerRequest $request): Collection
    {
        return $request->approvalRecords()
            ->with(['step.role', 'decider:id,name,email'])
            ->get();
    }

    private function advanceStatus(ManpowerRequest $request, ApprovalDecision $decision, ApprovalStep $step): void
    {
        match ($decision) {
            ApprovalDecision::Rejected => $request->update([
                'status' => RequestStatus::Rejected,
                'rejection_reason' => $request->rejection_reason, // notes stored on record
            ]),
            ApprovalDecision::RevisionRequired => $request->update([
                'status' => RequestStatus::RevisionRequired,
                // step stays: revision at stage N re-enters at stage N
            ]),
            ApprovalDecision::Approved => $this->advanceOnApproval($request, $step),
        };
    }

    private function advanceOnApproval(ManpowerRequest $request, ApprovalStep $step): void
    {
        if ($step->step_order >= $this->getFinalStepOrder()) {
            $request->update(['status' => RequestStatus::FullyApproved]);

            return;
        }

        $request->update([
            'status' => RequestStatus::pendingForStep($step->step_order + 1),
            'current_approval_step' => $step->step_order + 1,
        ]);
    }

    private function getFinalStepOrder(): int
    {
        return ApprovalStep::query()
            ->whereHas('workflow', fn ($q) => $q->where('is_active', true))
            ->max('step_order') ?? 3;
    }

    private function getCurrentStep(ManpowerRequest $request): ApprovalStep
    {
        $step = ApprovalStep::query()
            ->whereHas('workflow', fn ($q) => $q->where('is_active', true))
            ->where('step_order', $request->current_approval_step)
            ->first();

        if (! $step) {
            throw new InvalidWorkflowStateException(
                "Tidak ada tahap approval aktif untuk step {$request->current_approval_step}."
            );
        }

        return $step;
    }
}
