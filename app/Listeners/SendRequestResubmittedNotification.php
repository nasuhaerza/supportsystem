<?php

namespace App\Listeners;

use App\Events\ManpowerRequestResubmitted;
use App\Notifications\ApprovalRequiredNotification;
use App\Services\NotificationService;

class SendRequestResubmittedNotification
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function handle(ManpowerRequestResubmitted $event): void
    {
        $request = $event->request;
        $role = $request->currentApproverRole() ?? 'sdm';

        $this->notificationService->notifyRole(
            $role,
            new ApprovalRequiredNotification($request)
        );
    }
}
