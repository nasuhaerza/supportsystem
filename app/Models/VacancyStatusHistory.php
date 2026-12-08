<?php

namespace App\Models;

use App\Enums\VacancyStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VacancyStatusHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'job_vacancy_id', 'from_status', 'to_status',
        'reason', 'changed_by', 'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function fromStatusEnum(): ?VacancyStatus
    {
        return $this->from_status ? VacancyStatus::tryFrom($this->from_status) : null;
    }

    public function toStatusEnum(): ?VacancyStatus
    {
        return VacancyStatus::tryFrom($this->to_status);
    }
}
