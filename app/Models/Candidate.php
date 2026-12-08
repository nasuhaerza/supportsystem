<?php

namespace App\Models;

use App\Enums\CandidateStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'job_vacancy_id', 'full_name', 'email', 'phone',
        'date_of_birth', 'gender', 'address',
        'last_education', 'education_major', 'education_institution',
        'graduation_year', 'gpa', 'years_of_experience',
        'current_employment_status', 'status', 'notes', 'registered_at',
    ];

    protected $casts = [
        'status' => CandidateStatus::class,
        'date_of_birth' => 'date',
        'gpa' => 'decimal:2',
        'registered_at' => 'datetime',
    ];

    // ── Relationships ────────────────────────────────────────────────

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CandidateDocument::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(CandidateAssessment::class);
    }

    public function topsisResult(): HasOne
    {
        $latestVersion = TopsisResult::where('job_vacancy_id', $this->job_vacancy_id)
            ->where('candidate_id', $this->id)
            ->max('version') ?? 0;

        return $this->hasOne(TopsisResult::class)
            ->where('version', $latestVersion);
    }
}
