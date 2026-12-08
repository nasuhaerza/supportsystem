<?php

namespace App\Policies;

use App\Enums\RequestStatus;
use App\Models\JobVacancy;
use App\Models\ManpowerRequest;
use App\Models\User;

class JobVacancyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function view(User $user, JobVacancy $vacancy): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function create(User $user, ManpowerRequest $request): bool
    {
        if (! $user->hasAnyRole(['admin', 'sdm'])) {
            return false;
        }

        return $request->status === RequestStatus::FullyApproved;
    }

    public function update(User $user, JobVacancy $vacancy): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function delete(User $user, JobVacancy $vacancy): bool
    {
        return $user->hasRole('admin');
    }
}
