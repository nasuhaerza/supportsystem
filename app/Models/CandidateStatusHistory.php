<?php

namespace App\Models;

use App\Enums\CandidateStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateStatusHistory extends Model
{
    // Immutable — no updated_at
    public const UPDATED_AT = null;

    protected $fillable = [
        'application_id', 'from_status', 'to_status',
        'reason', 'changed_by', 'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(CandidateApplication::class, 'application_id');
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function fromStatusEnum(): ?CandidateStatus
    {
        return $this->from_status ? CandidateStatus::from($this->from_status) : null;
    }

    public function toStatusEnum(): CandidateStatus
    {
        return CandidateStatus::from($this->to_status);
    }
}
