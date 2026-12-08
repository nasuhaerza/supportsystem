<?php

namespace App\Listeners;

use App\Events\ManpowerRequestFullyApproved;
use App\Models\User;
use App\Notifications\RequestFullyApprovedNotification;
use App\Services\NotificationService;

class SendRequestFullyApprovedNotification
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function handle(ManpowerRequestFullyApproved $event): void
    {
        $request = $event->request->fresh(['requester']);

        // Notify the requester
        if ($request->requester instanceof User) {
            $this->notificationService->notifyUser(
                $request->requester,
                new RequestFullyApprovedNotification($request)
            );
        }
    }
}
