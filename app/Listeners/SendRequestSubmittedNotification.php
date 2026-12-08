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
        $this->notificationService->notifyRole(
            'sdm',
            new ApprovalRequiredNotification($event->request)
        );
    }
}
