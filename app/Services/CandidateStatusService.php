<?php

namespace App\Services;

use App\Enums\CandidateStatus;
use App\Exceptions\InvalidStatusTransitionException;
use App\Models\CandidateApplication;
use App\Models\CandidateStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CandidateStatusService
{
    /**
     * Transition an application to a new status.
     * Validates the transition, persists the history, and fires audit trail.
     */
    public function transition(
        CandidateApplication $application,
        CandidateStatus $newStatus,
        User $actor,
        ?string $reason = null
    ): CandidateApplication {
        $currentStatus = $application->status;

        if (! $currentStatus->canTransitionTo($newStatus)) {
            throw new InvalidStatusTransitionException($currentStatus->value, $newStatus->value);
        }

        return DB::transaction(function () use ($application, $newStatus, $actor, $reason, $currentStatus) {
            $application->update([
                'status' => $newStatus,
                'status_changed_by' => $actor->id,
                'status_changed_at' => now(),
                'notes' => $reason ?? $application->notes,
            ]);

            CandidateStatusHistory::create([
                'application_id' => $application->id,
                'from_status' => $currentStatus->value,
                'to_status' => $newStatus->value,
                'reason' => $reason,
                'changed_by' => $actor->id,
                'changed_at' => now(),
            ]);

            return $application->fresh();
        });
    }

    /**
     * @return array<array{value: string, label: string}>
     */
    public function allowedTransitions(CandidateApplication $application): array
    {
        return collect($application->status->allowedTransitions())
            ->map(fn (CandidateStatus $s) => ['value' => $s->value, 'label' => $s->label()])
            ->values()
            ->toArray();
    }
}
