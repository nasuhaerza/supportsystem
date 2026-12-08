<?php

namespace App\Models;

use App\Enums\CandidateStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CandidateApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'candidate_id', 'job_vacancy_id', 'status',
        'notes', 'status_changed_by', 'status_changed_at', 'applied_at',
    ];

    protected $casts = [
        'status' => CandidateStatus::class,
        'status_changed_at' => 'datetime',
        'applied_at' => 'datetime',
    ];

    // ── Relationships ────────────────────────────────────────────────

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }

    public function statusChanger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'status_changed_by');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(CandidateStatusHistory::class, 'application_id')
            ->orderBy('changed_at');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CandidateDocument::class, 'application_id');
    }

    // ── Business Logic ───────────────────────────────────────────────

    public function isFinal(): bool
    {
        return $this->status->isFinal();
    }
}
