<?php

namespace App\Notifications;

use App\Models\ManpowerRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RequestRejectedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly ManpowerRequest $request,
        private readonly ?string $reason = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => "Pengajuan {$this->request->request_number} telah ditolak.",
            'request_id' => $this->request->id,
            'request_number' => $this->request->request_number,
            'position_name' => $this->request->position_name,
            'reason' => $this->reason,
        ];
    }
}
