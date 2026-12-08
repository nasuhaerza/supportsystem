<?php

namespace App\Listeners;

use App\Events\ManpowerRequestSubmitted;
use App\Notifications\ApprovalRequiredNotification;
use App\Services\NotificationService;

class SendRequestSubmittedNotification
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function handle(ManpowerRequestSubmitted $event): void
    {
        $request = $event->request;
        $role = $request->currentApproverRole() ?? 'sdm';

        $this->notificationService->notifyRole(
            $role,
            new ApprovalRequiredNotification($request)
        );
    }
}
