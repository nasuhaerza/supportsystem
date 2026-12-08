<?php

namespace App\Observers;

use App\Models\Candidate;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;

class CandidateObserver
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function created(Candidate $candidate): void
    {
        $this->auditLogService->log(Auth::id(), 'create', 'candidate', $candidate, null, $candidate->toArray());
    }

    public function updated(Candidate $candidate): void
    {
        $this->auditLogService->log(Auth::id(), 'update', 'candidate', $candidate, $candidate->getOriginal(), $candidate->getDirty());
    }

    public function deleted(Candidate $candidate): void
    {
        $this->auditLogService->log(Auth::id(), 'delete', 'candidate', $candidate);
    }
}
