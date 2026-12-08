<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Notifications\Notification;

class NotificationService
{
    /**
     * Send a notification to all users with a given role.
     */
    public function notifyRole(string $roleName, Notification $notification): void
    {
        User::whereHas('roles', fn ($q) => $q->where('name', $roleName))
            ->where('is_active', true)
            ->each(fn (User $user) => $user->notify($notification));
    }

    /**
     * Send a notification to a specific user.
     */
    public function notifyUser(User $user, Notification $notification): void
    {
        $user->notify($notification);
    }
}
