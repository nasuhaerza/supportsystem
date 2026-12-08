<?php

namespace App\Listeners;

use App\Enums\ApprovalDecision;
use App\Enums\RequestStatus;
use App\Events\ApprovalDecisionRecorded;
use App\Notifications\ApprovalDecisionNotification;
use App\Notifications\ApprovalRequiredNotification;
use App\Services\NotificationService;

class SendApprovalDecisionNotification
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function handle(ApprovalDecisionRecorded $event): void
    {
        $request = $event->request->fresh();
        $record = $event->record;
        $requester = $request->requester;

        // Notify the requester of the decision
        if ($requester instanceof \App\Models\User) {
            $this->notificationService->notifyUser(
                $requester,
                new ApprovalDecisionNotification($request, $record)
            );
        }

        // Notify the next approver if approved
        if ($record->decision === ApprovalDecision::Approved) {
            $nextRole = match ($request->status) {
                RequestStatus::FinanceApproved => 'finance',
                RequestStatus::UnderPimpinanReview => 'pimpinan',
                default => null,
            };

            if ($nextRole) {
                $this->notificationService->notifyRole(
                    $nextRole,
                    new ApprovalRequiredNotification($request)
                );
            }
        }
    }
}
