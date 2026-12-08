<?php

namespace App\Notifications;

use App\Models\ApprovalRecord;
use App\Models\ManpowerRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RequestRevisionRequiredNotification extends Notification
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
            'message' => "Pengajuan {$this->request->request_number} memerlukan revisi: {$this->record->notes}",
            'request_id' => $this->request->id,
            'request_number' => $this->request->request_number,
            'stage' => $this->record->step?->step_name,
            'notes' => $this->record->notes,
        ];
    }
}
