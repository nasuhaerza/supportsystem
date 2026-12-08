<?php

namespace App\Policies;

use App\Enums\RequestStatus;
use App\Enums\VacancyStatus;
use App\Models\JobVacancy;
use App\Models\ManpowerRequest;
use App\Models\User;

class JobVacancyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('vacancy.view')
            || $user->hasAnyRole(['admin', 'sdm']);
    }

    public function view(User $user, JobVacancy $vacancy): bool
    {
        if ($user->hasAnyRole(['admin', 'sdm'])) {
            return true;
        }

        // Requester can see vacancies from their own division's approved requests
        if ($user->hasRole('requester')) {
            return $vacancy->division_id !== null
                && $user->division_id === $vacancy->division_id;
        }

        return false;
    }

    public function create(User $user, ?ManpowerRequest $request = null): bool
    {
        if (! $user->hasAnyRole(['admin', 'sdm'])) {
            return false;
        }

        if ($request !== null) {
            return $request->status === RequestStatus::FullyApproved;
        }

        return true;
    }

    public function update(User $user, JobVacancy $vacancy): bool
    {
        if (! $user->hasAnyRole(['admin', 'sdm'])) {
            return false;
        }

        return $vacancy->isEditable();
    }

    public function publish(User $user, JobVacancy $vacancy): bool
    {
        return $user->hasAnyRole(['admin', 'sdm'])
            && $vacancy->status === VacancyStatus::Draft;
    }

    public function close(User $user, JobVacancy $vacancy): bool
    {
        return $user->hasAnyRole(['admin', 'sdm'])
            && $vacancy->status === VacancyStatus::Published;
    }

    public function cancel(User $user, JobVacancy $vacancy): bool
    {
        return $user->hasAnyRole(['admin', 'sdm'])
            && in_array($vacancy->status, [VacancyStatus::Draft, VacancyStatus::Published]);
    }

    public function delete(User $user, JobVacancy $vacancy): bool
    {
        return $user->hasRole('admin');
    }
}
