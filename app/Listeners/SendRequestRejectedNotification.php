<?php

namespace App\Listeners;

use App\Events\ManpowerRequestRejected;
use App\Models\User;
use App\Notifications\RequestRejectedNotification;
use App\Services\NotificationService;

class SendRequestRejectedNotification
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function handle(ManpowerRequestRejected $event): void
    {
        $request = $event->request->fresh(['requester']);

        if ($request->requester instanceof User) {
            $this->notificationService->notifyUser(
                $request->requester,
                new RequestRejectedNotification($request, $event->reason)
            );
        }
    }
}
