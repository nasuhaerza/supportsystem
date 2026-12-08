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

    /**
     * Record-level visibility:
     * - admin, sdm: all requests
     * - requester: own requests only
     * - finance: requests that have passed the SDM stage
     * - pimpinan: requests that have passed the Finance stage
     */
    public function view(User $user, ManpowerRequest $request): bool
    {
        if ($user->hasAnyRole(['admin', 'sdm'])) {
            return true;
        }

        if ($user->hasRole('requester') && $user->id === $request->requested_by) {
            return true;
        }

        if ($user->hasRole('finance')) {
            // Finance sees requests that have passed the SDM stage (step >= 2)
            return $request->current_approval_step >= 2;
        }

        if ($user->hasRole('pimpinan')) {
            // Pimpinan sees requests that have passed the Finance stage (step >= 3)
            return $request->current_approval_step >= 3;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('request.create')
            || $user->hasAnyRole(['admin', 'requester']);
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

    public function resubmit(User $user, ManpowerRequest $request): bool
    {
        return $this->update($user, $request);
    }

    public function cancel(User $user, ManpowerRequest $request): bool
    {
        if ($request->status->isTerminal()) {
            return false;
        }

        return $user->hasRole('admin') || $user->id === $request->requested_by;
    }

    /**
     * Only the role bound to the currently pending stage may decide,
     * and only while the request is actually pending at that stage.
     */
    public function decide(User $user, ManpowerRequest $request): bool
    {
        $approverRole = $request->currentApproverRole();

        if ($approverRole === null) {
            return false;
        }

        return $user->hasRole($approverRole);
    }

    public function viewApprovalHistory(User $user, ManpowerRequest $request): bool
    {
        return $this->view($user, $request);
    }
}
