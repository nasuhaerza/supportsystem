<?php

namespace App\Policies;

use App\Models\Criteria;
use App\Models\User;

class CriteriaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function view(User $user, Criteria $criteria): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function update(User $user, Criteria $criteria): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function delete(User $user, Criteria $criteria): bool
    {
        return $user->hasRole('admin');
    }
}
