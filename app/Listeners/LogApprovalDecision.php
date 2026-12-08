<?php

namespace App\Listeners;

use App\Events\ApprovalDecisionRecorded;
use App\Services\AuditLogService;

class LogApprovalDecision
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function handle(ApprovalDecisionRecorded $event): void
    {
        $this->auditLogService->log(
            userId: $event->record->decided_by,
            action: 'approve',
            module: 'approval',
            model: $event->request,
            newValues: [
                'decision' => $event->record->decision->value,
                'notes' => $event->record->notes,
            ]
        );
    }
}
