<?php

namespace App\Models;

use App\Enums\EmploymentType;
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
        'position_name', 'employment_type', 'quantity',
        'reason', 'estimated_budget', 'target_start_date',
        'status', 'current_approval_step',
        'rejection_reason', 'submitted_at',
    ];

    protected $casts = [
        'employment_type' => EmploymentType::class,
        'status' => RequestStatus::class,
        'estimated_budget' => 'decimal:2',
        'target_start_date' => 'date',
        'submitted_at' => 'datetime',
        'quantity' => 'integer',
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
}
