<?php

namespace App\Observers;

use App\Models\ManpowerRequest;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;

class ManpowerRequestObserver
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function created(ManpowerRequest $request): void
    {
        $this->auditLogService->log(
            userId: Auth::id(),
            action: 'create',
            module: 'manpower_request',
            model: $request,
            newValues: $request->toArray()
        );
    }

    public function updated(ManpowerRequest $request): void
    {
        $this->auditLogService->log(
            userId: Auth::id(),
            action: 'update',
            module: 'manpower_request',
            model: $request,
            oldValues: $request->getOriginal(),
            newValues: $request->getDirty()
        );
    }

    public function deleted(ManpowerRequest $request): void
    {
        $this->auditLogService->log(
            userId: Auth::id(),
            action: 'delete',
            module: 'manpower_request',
            model: $request
        );
    }
}
