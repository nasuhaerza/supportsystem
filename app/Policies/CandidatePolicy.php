<?php

namespace App\Policies;

use App\Models\Candidate;
use App\Models\User;

class CandidatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function view(User $user, Candidate $candidate): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function update(User $user, Candidate $candidate): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function delete(User $user, Candidate $candidate): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function downloadDocument(User $user, Candidate $candidate): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }
}
