<?php

namespace App\Notifications;

use App\Models\ApprovalRecord;
use App\Models\ManpowerRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApprovalDecisionNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly ManpowerRequest $request,
        private readonly ApprovalRecord $record
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => "Pengajuan {$this->request->request_number} telah {$this->record->decision->label()}.",
            'request_id' => $this->request->id,
            'request_number' => $this->request->request_number,
            'decision' => $this->record->decision->value,
            'notes' => $this->record->notes,
        ];
    }
}
