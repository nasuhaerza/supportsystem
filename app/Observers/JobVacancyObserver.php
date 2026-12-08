<?php

namespace App\Observers;

use App\Models\JobVacancy;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;

class JobVacancyObserver
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function created(JobVacancy $vacancy): void
    {
        $this->auditLogService->log(Auth::id(), 'create', 'vacancy', $vacancy, null, $vacancy->toArray());
    }

    public function updated(JobVacancy $vacancy): void
    {
        $this->auditLogService->log(Auth::id(), 'update', 'vacancy', $vacancy, $vacancy->getOriginal(), $vacancy->getDirty());
    }

    public function deleted(JobVacancy $vacancy): void
    {
        $this->auditLogService->log(Auth::id(), 'delete', 'vacancy', $vacancy);
    }
}
