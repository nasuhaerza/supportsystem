<?php

namespace App\Models;

use App\Enums\ApprovalDecision;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApprovalRecord extends Model
{
    protected $fillable = [
        'manpower_request_id', 'approval_step_id',
        'decided_by', 'decision', 'notes', 'decided_at',
    ];

    protected $casts = [
        'decision' => ApprovalDecision::class,
        'decided_at' => 'datetime',
    ];

    public function manpowerRequest(): BelongsTo
    {
        return $this->belongsTo(ManpowerRequest::class);
    }

    public function step(): BelongsTo
    {
        return $this->belongsTo(ApprovalStep::class, 'approval_step_id');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
