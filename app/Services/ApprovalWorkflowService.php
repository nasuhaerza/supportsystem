<?php

namespace App\Services;

use App\Enums\ApprovalDecision;
use App\Enums\RequestStatus;
use App\Exceptions\InvalidWorkflowStateException;
use App\Exceptions\UnauthorizedApprovalException;
use App\Models\ApprovalRecord;
use App\Models\ApprovalStep;
use App\Models\ManpowerRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ApprovalWorkflowService
{
    public function initializeWorkflow(ManpowerRequest $request): void
    {
        $request->update([
            'status' => RequestStatus::UnderSdmReview,
            'current_approval_step' => 1,
            'submitted_at' => now(),
        ]);
    }

    public function recordDecision(
        ManpowerRequest $request,
        User $decidedBy,
        ApprovalDecision $decision,
        ?string $notes = null
    ): void {
        DB::transaction(function () use ($request, $decidedBy, $decision, $notes) {
            $this->validateApproverAuthority($request, $decidedBy);

            $step = $this->getCurrentStep($request);

            ApprovalRecord::create([
                'manpower_request_id' => $request->id,
                'approval_step_id' => $step->id,
                'decided_by' => $decidedBy->id,
                'decision' => $decision,
                'notes' => $notes,
                'decided_at' => now(),
            ]);

            $this->advanceStatus($request, $decision, $step);
        });
    }

    public function validateApproverAuthority(ManpowerRequest $request, User $user): void
    {
        $step = $this->getCurrentStep($request);

        if (! $user->roles()->where('id', $step->role_id)->exists()) {
            throw new UnauthorizedApprovalException;
        }
    }

    private function advanceStatus(
        ManpowerRequest $request,
        ApprovalDecision $decision,
        ApprovalStep $step
    ): void {
        $nextStatus = match ($decision) {
            ApprovalDecision::Rejected => RequestStatus::Rejected,
            ApprovalDecision::RevisionRequired => RequestStatus::RevisionRequired,
            ApprovalDecision::Approved => $this->resolveNextStatus($step),
        };

        $request->update([
            'status' => $nextStatus,
            'current_approval_step' => $decision === ApprovalDecision::Approved
                ? $step->step_order + 1
                : $request->current_approval_step,
        ]);
    }

    private function resolveNextStatus(ApprovalStep $step): RequestStatus
    {
        return match ($step->step_order) {
            1 => RequestStatus::FinanceApproved,   // After SDM → Finance reviews
            2 => RequestStatus::UnderPimpinanReview,
            3 => RequestStatus::FullyApproved,
            default => throw new InvalidWorkflowStateException("Unknown step order: {$step->step_order}"),
        };
    }

    private function getCurrentStep(ManpowerRequest $request): ApprovalStep
    {
        $step = ApprovalStep::whereHas('workflow', fn ($q) => $q->where('is_active', true))
            ->where('step_order', $request->current_approval_step)
            ->first();

        if (! $step) {
            throw new InvalidWorkflowStateException(
                "No active approval step found for order {$request->current_approval_step}."
            );
        }

        return $step;
    }
}
