<?php

namespace App\Observers;

use App\Models\ApprovalRecord;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;

class ApprovalRecordObserver
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function created(ApprovalRecord $record): void
    {
        $this->auditLogService->log(
            userId: Auth::id(),
            action: $record->decision->value,
            module: 'approval',
            model: $record,
            newValues: [
                'decision' => $record->decision->value,
                'manpower_request_id' => $record->manpower_request_id,
                'notes' => $record->notes,
            ]
        );
    }
}
