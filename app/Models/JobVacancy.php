<?php

namespace App\Models;

use App\Enums\EducationLevel;
use App\Enums\EmploymentType;
use App\Enums\JobCategory;
use App\Enums\VacancyStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobVacancy extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vacancy_number', 'manpower_request_id', 'division_id',
        'title', 'position_name', 'job_category', 'employment_type',
        'quantity', 'work_location', 'description', 'requirements_summary',
        'required_education_level', 'required_experience_years', 'required_skills',
        'notes', 'open_date', 'close_date', 'max_candidates',
        'status', 'created_by', 'published_at', 'closed_at',
    ];

    protected $casts = [
        'status' => VacancyStatus::class,
        'job_category' => JobCategory::class,
        'employment_type' => EmploymentType::class,
        'required_education_level' => EducationLevel::class,
        'open_date' => 'date',
        'close_date' => 'date',
        'published_at' => 'datetime',
        'closed_at' => 'datetime',
        'quantity' => 'integer',
        'required_experience_years' => 'integer',
    ];

    // ── Relationships ────────────────────────────────────────────────

    public function manpowerRequest(): BelongsTo
    {
        return $this->belongsTo(ManpowerRequest::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Direct applications for this vacancy */
    public function applications(): HasMany
    {
        return $this->hasMany(CandidateApplication::class);
    }

    /** All candidates linked through applications */
    public function candidates(): BelongsToMany
    {
        return $this->belongsToMany(Candidate::class, 'candidate_applications')
            ->withPivot(['id', 'status', 'notes', 'applied_at', 'status_changed_at'])
            ->withTimestamps();
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(VacancyStatusHistory::class)->orderBy('changed_at');
    }

    // SPK relations (Increment 4)
    public function criteria(): BelongsToMany
    {
        return $this->belongsToMany(Criteria::class, 'job_criteria')
            ->withPivot('is_active', 'sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    public function jobCriteria(): HasMany
    {
        return $this->hasMany(JobCriteria::class)->orderBy('sort_order');
    }

    public function ahpComparisons(): HasMany
    {
        return $this->hasMany(AhpComparison::class);
    }

    public function ahpWeights(): HasMany
    {
        return $this->hasMany(AhpWeight::class);
    }

    public function topsisResults(): HasMany
    {
        return $this->hasMany(TopsisResult::class);
    }

    // ── Business Logic ───────────────────────────────────────────────

    public function isAcceptingCandidates(): bool
    {
        return $this->status->isAcceptingCandidates();
    }

    public function isEditable(): bool
    {
        return $this->status->isEditable();
    }

    public function applicantCount(): int
    {
        return $this->applications()->count();
    }

    public function applicantCountByStatus(string $status): int
    {
        return $this->applications()->where('status', $status)->count();
    }
}
