<?php

namespace App\Models;

use App\Enums\EducationLevel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'full_name', 'email', 'phone',
        'date_of_birth', 'gender', 'address',
        'last_education', 'education_major', 'education_institution',
        'graduation_year', 'gpa', 'years_of_experience',
        'experience_summary', 'skills', 'current_employment_status',
        'notes', 'created_by', 'registered_at',
    ];

    protected $casts = [
        'last_education' => EducationLevel::class,
        'date_of_birth' => 'date',
        'gpa' => 'decimal:2',
        'registered_at' => 'datetime',
        'years_of_experience' => 'integer',
    ];

    // ── Relationships ────────────────────────────────────────────────

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(CandidateApplication::class);
    }

    /** Vacancies applied to through applications */
    public function vacancies(): BelongsToMany
    {
        return $this->belongsToMany(JobVacancy::class, 'candidate_applications')
            ->withPivot(['id', 'status', 'notes', 'applied_at', 'status_changed_at'])
            ->withTimestamps();
    }

    /** Documents attached to this candidate (profile-level) */
    public function documents(): HasMany
    {
        return $this->hasMany(CandidateDocument::class);
    }

    /** Assessments (Increment 4) */
    public function assessments(): HasMany
    {
        return $this->hasMany(CandidateAssessment::class);
    }
}
