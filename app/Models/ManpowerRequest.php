<?php

namespace App\Models;

use App\Enums\EducationLevel;
use App\Enums\EmploymentType;
use App\Enums\JobCategory;
use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ManpowerRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'request_number', 'division_id', 'requested_by',
        'title', 'position_name', 'job_category', 'employment_type',
        'quantity', 'work_location', 'reason', 'job_description',
        'required_education_level', 'required_experience_years', 'required_skills',
        'estimated_salary', 'estimated_budget', 'target_start_date',
        'status', 'current_approval_step',
        'rejection_reason', 'submitted_at', 'resubmitted_at', 'cancelled_at',
    ];

    protected $casts = [
        'job_category' => JobCategory::class,
        'employment_type' => EmploymentType::class,
        'required_education_level' => EducationLevel::class,
        'status' => RequestStatus::class,
        'estimated_salary' => 'decimal:2',
        'estimated_budget' => 'decimal:2',
        'target_start_date' => 'date',
        'submitted_at' => 'datetime',
        'resubmitted_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'quantity' => 'integer',
        'required_experience_years' => 'integer',
        'current_approval_step' => 'integer',
    ];

    // ── Relationships ────────────────────────────────────────────────

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(RequestRequirement::class)->orderBy('sort_order');
    }

    public function mandatoryRequirements(): HasMany
    {
        return $this->hasMany(RequestRequirement::class)
            ->where('is_mandatory', true)
            ->orderBy('sort_order');
    }

    public function additionalRequirements(): HasMany
    {
        return $this->hasMany(RequestRequirement::class)
            ->where('is_mandatory', false)
            ->orderBy('sort_order');
    }

    public function approvalRecords(): HasMany
    {
        return $this->hasMany(ApprovalRecord::class)->orderBy('decided_at');
    }

    public function vacancies(): HasMany
    {
        return $this->hasMany(JobVacancy::class);
    }

    // ── Business Logic ───────────────────────────────────────────────

    public function isEditable(): bool
    {
        return $this->status->isEditable();
    }

    public function isFullyApproved(): bool
    {
        return $this->status === RequestStatus::FullyApproved;
    }

    public function isPendingApproval(): bool
    {
        return $this->status->isPending();
    }

    /** The role name responsible for the current pending step (null if not pending). */
    public function currentApproverRole(): ?string
    {
        return match ($this->status) {
            RequestStatus::Submitted, RequestStatus::UnderSdmReview => 'sdm',
            RequestStatus::UnderFinanceReview => 'finance',
            RequestStatus::UnderPimpinanReview => 'pimpinan',
            default => null,
        };
    }

    /** Estimated total = salary per person × quantity (when both present). */
    public function computedTotalBudget(): ?string
    {
        if ($this->estimated_salary === null) {
            return $this->estimated_budget;
        }

        return number_format((float) $this->estimated_salary * $this->quantity, 2, '.', '');
    }
}
