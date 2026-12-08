<?php

namespace App\Models;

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
        'vacancy_number', 'manpower_request_id', 'title',
        'description', 'requirements_summary',
        'open_date', 'close_date', 'max_candidates',
        'status', 'created_by',
    ];

    protected $casts = [
        'status' => VacancyStatus::class,
        'open_date' => 'date',
        'close_date' => 'date',
    ];

    // ── Relationships ────────────────────────────────────────────────

    public function manpowerRequest(): BelongsTo
    {
        return $this->belongsTo(ManpowerRequest::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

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

    public function activeAhpWeights(): HasMany
    {
        return $this->hasMany(AhpWeight::class)->where('is_active', true);
    }

    public function topsisResults(): HasMany
    {
        return $this->hasMany(TopsisResult::class);
    }

    public function latestTopsisResults(): HasMany
    {
        $latestVersion = $this->topsisResults()->max('version') ?? 0;

        return $this->hasMany(TopsisResult::class)
            ->where('version', $latestVersion)
            ->orderBy('rank');
    }
}
