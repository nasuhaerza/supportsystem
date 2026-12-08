<?php

namespace App\Policies;

use App\Models\TopsisResult;
use App\Models\User;

class TopsisResultPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function view(User $user, TopsisResult $result): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function run(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }
}
