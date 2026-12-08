<?php

namespace App\Listeners;

use App\Events\ManpowerRequestRevisionRequired;
use App\Models\User;
use App\Notifications\RequestRevisionRequiredNotification;
use App\Services\NotificationService;

class SendRequestRevisionRequiredNotification
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function handle(ManpowerRequestRevisionRequired $event): void
    {
        $request = $event->request->fresh(['requester']);

        if ($request->requester instanceof User) {
            $this->notificationService->notifyUser(
                $request->requester,
                new RequestRevisionRequiredNotification($request, $event->record)
            );
        }
    }
}
