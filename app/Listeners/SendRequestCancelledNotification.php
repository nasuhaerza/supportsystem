<?php

namespace App\Listeners;

use App\Events\ManpowerRequestCancelled;
use App\Notifications\RequestCancelledNotification;
use App\Services\NotificationService;

class SendRequestCancelledNotification
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function handle(ManpowerRequestCancelled $event): void
    {
        $request = $event->request;
        $role = $request->currentApproverRole();

        // If cancelled while pending at a stage, inform that stage's approver
        if ($role !== null) {
            $this->notificationService->notifyRole(
                $role,
                new RequestCancelledNotification($request)
            );
        }
    }
}
