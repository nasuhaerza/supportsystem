<?php

namespace App\Policies;

use App\Models\ManpowerRequest;
use App\Models\User;

class ManpowerRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'sdm', 'finance', 'pimpinan', 'requester']);
    }

    public function view(User $user, ManpowerRequest $request): bool
    {
        if ($user->hasAnyRole(['admin', 'sdm', 'finance', 'pimpinan'])) {
            return true;
        }

        return $user->id === $request->requested_by;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'requester']);
    }

    public function update(User $user, ManpowerRequest $request): bool
    {
        if (! $request->status->isEditable()) {
            return false;
        }

        return $user->hasRole('admin') || $user->id === $request->requested_by;
    }

    public function delete(User $user, ManpowerRequest $request): bool
    {
        return $user->hasRole('admin');
    }

    public function submit(User $user, ManpowerRequest $request): bool
    {
        return $this->update($user, $request);
    }
}
