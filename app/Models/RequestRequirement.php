<?php

namespace App\Models;

use App\Enums\RequirementType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestRequirement extends Model
{
    protected $fillable = [
        'manpower_request_id', 'requirement_type',
        'description', 'is_mandatory', 'sort_order',
    ];

    protected $casts = [
        'requirement_type' => RequirementType::class,
        'is_mandatory' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function manpowerRequest(): BelongsTo
    {
        return $this->belongsTo(ManpowerRequest::class);
    }
}
