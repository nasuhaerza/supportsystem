<?php

namespace App\Policies;

use App\Models\Candidate;
use App\Models\CandidateApplication;
use App\Models\CandidateDocument;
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

    public function archive(User $user, Candidate $candidate): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function delete(User $user, Candidate $candidate): bool
    {
        return $user->hasRole('admin');
    }

    public function changeStatus(User $user, CandidateApplication $application): bool
    {
        return $user->hasAnyRole(['admin', 'sdm'])
            && ! $application->isFinal();
    }

    public function uploadDocument(User $user, Candidate $candidate): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function downloadDocument(User $user, CandidateDocument $document): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }

    public function deleteDocument(User $user, CandidateDocument $document): bool
    {
        return $user->hasAnyRole(['admin', 'sdm']);
    }
}
