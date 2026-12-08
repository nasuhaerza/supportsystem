<?php

namespace App\Listeners;

use App\Enums\ApprovalDecision;
use App\Events\ApprovalDecisionRecorded;
use App\Models\User;
use App\Notifications\ApprovalDecisionNotification;
use App\Notifications\ApprovalRequiredNotification;
use App\Services\NotificationService;

class SendApprovalDecisionNotification
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function handle(ApprovalDecisionRecorded $event): void
    {
        $request = $event->request->fresh(['division', 'requester']);
        $record = $event->record;

        // Notify the requester of the decision
        if ($request->requester instanceof User) {
            $this->notificationService->notifyUser(
                $request->requester,
                new ApprovalDecisionNotification($request, $record)
            );
        }

        // Notify the next approver when the request advances
        if ($record->decision === ApprovalDecision::Approved) {
            $nextRole = $request->currentApproverRole();

            if ($nextRole !== null) {
                $this->notificationService->notifyRole(
                    $nextRole,
                    new ApprovalRequiredNotification($request)
                );
            }
        }
    }
}
