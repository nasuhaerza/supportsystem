<?php

namespace App\Notifications;

use App\Models\JobVacancy;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SelectionCompletedNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly JobVacancy $vacancy) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => "Proses seleksi TOPSIS untuk lowongan {$this->vacancy->vacancy_number} telah selesai.",
            'vacancy_id' => $this->vacancy->id,
            'vacancy_number' => $this->vacancy->vacancy_number,
            'title' => $this->vacancy->title,
        ];
    }
}
