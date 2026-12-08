<?php

namespace App\Services;

use App\Enums\RequestStatus;
use App\Events\ManpowerRequestCancelled;
use App\Events\ManpowerRequestResubmitted;
use App\Events\ManpowerRequestSubmitted;
use App\Exceptions\InvalidWorkflowStateException;
use App\Models\ManpowerRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ManpowerRequestService
{
    public function __construct(
        private readonly RequestNumberGenerator $numberGenerator
    ) {}

    /**
     * Create a new manpower request (status: draft).
     *
     * @param  array<string, mixed>  $data  Validated request data
     * @param  array<int, array{type: string, description: string, is_mandatory: bool}>  $requirements
     */
    public function createRequest(User $requester, array $data, array $requirements = []): ManpowerRequest
    {
        return DB::transaction(function () use ($requester, $data, $requirements) {
            $request = ManpowerRequest::create([
                ...$data,
                'request_number' => $this->numberGenerator->generate(),
                'requested_by' => $requester->id,
                'status' => RequestStatus::Draft,
                'current_approval_step' => 0,
            ]);

            $this->syncRequirements($request, $requirements);

            return $request->fresh(['division', 'requirements']);
        });
    }

    /**
     * Update an editable request (draft or revision_required).
     */
    public function updateRequest(ManpowerRequest $request, User $user, array $data, array $requirements = []): ManpowerRequest
    {
        return DB::transaction(function () use ($request, $data, $requirements) {
            $this->assertEditable($request);

            $request->update($data);

            if ($requirements !== []) {
                $this->syncRequirements($request, $requirements);
            }

            return $request->fresh(['division', 'requirements']);
        });
    }

    /**
     * Submit a draft request into the approval workflow (starts at SDM).
     */
    public function submitRequest(ManpowerRequest $request): ManpowerRequest
    {
        return DB::transaction(function () use ($request) {
            if ($request->status !== RequestStatus::Draft) {
                throw new InvalidWorkflowStateException(
                    'Hanya pengajuan berstatus Draft yang dapat dikirim.'
                );
            }

            $request->update([
                'status' => RequestStatus::UnderSdmReview,
                'current_approval_step' => 1,
                'submitted_at' => now(),
                'resubmitted_at' => null,
            ]);

            $fresh = $request->fresh(['division', 'requester', 'requirements']);
            event(new ManpowerRequestSubmitted($fresh));

            return $fresh;
        });
    }

    /**
     * Resubmit a revised request: re-enters the workflow at the stage
     * where the revision was requested. Previous approval history is kept.
     */
    public function resubmitRequest(ManpowerRequest $request): ManpowerRequest
    {
        return DB::transaction(function () use ($request) {
            if ($request->status !== RequestStatus::RevisionRequired) {
                throw new InvalidWorkflowStateException(
                    'Hanya pengajuan berstatus Revision Required yang dapat dikirim ulang.'
                );
            }

            $step = max(1, $request->current_approval_step);

            $request->update([
                'status' => RequestStatus::pendingForStep($step),
                'resubmitted_at' => now(),
            ]);

            $fresh = $request->fresh(['division', 'requester', 'requirements']);
            event(new ManpowerRequestResubmitted($fresh));

            return $fresh;
        });
    }

    /**
     * Cancel a request that is not yet decided or already returned to requester.
     */
    public function cancelRequest(ManpowerRequest $request, ?string $reason = null): ManpowerRequest
    {
        return DB::transaction(function () use ($request, $reason) {
            $cancellable = [
                RequestStatus::Draft,
                RequestStatus::Submitted,
                RequestStatus::RevisionRequired,
            ];

            if (! in_array($request->status, $cancellable, true)) {
                throw new InvalidWorkflowStateException(
                    'Pengajuan tidak dapat dibatalkan pada status '.$request->status->label().'.'
                );
            }

            $request->update([
                'status' => RequestStatus::Cancelled,
                'cancelled_at' => now(),
                'rejection_reason' => $reason,
            ]);

            $fresh = $request->fresh(['division', 'requester']);
            event(new ManpowerRequestCancelled($fresh));

            return $fresh;
        });
    }

    // ── Internals ──────────────────────────────────────────────────────

    private function assertEditable(ManpowerRequest $request): void
    {
        if (! $request->status->isEditable()) {
            throw new InvalidWorkflowStateException(
                'Pengajuan hanya dapat diubah pada status Draft atau Revision Required.'
            );
        }
    }

    /**
     * Replace the requirements collection with the given set.
     *
     * @param  array<int, array{type: string, description: string, is_mandatory: bool}>  $requirements
     */
    private function syncRequirements(ManpowerRequest $request, array $requirements): void
    {
        $request->requirements()->delete();

        foreach (array_values($requirements) as $index => $req) {
            if (blank($req['description'] ?? null)) {
                continue;
            }

            $request->requirements()->create([
                'requirement_type' => $req['type'],
                'description' => $req['description'],
                'is_mandatory' => (bool) ($req['is_mandatory'] ?? true),
                'sort_order' => $index,
            ]);
        }
    }
}
