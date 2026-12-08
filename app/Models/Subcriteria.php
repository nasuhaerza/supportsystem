<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subcriteria extends Model
{
    protected $fillable = [
        'criteria_id', 'name', 'description', 'numeric_value', 'sort_order',
    ];

    protected $casts = [
        'numeric_value' => 'decimal:4',
        'sort_order' => 'integer',
    ];

    public function criteria(): BelongsTo
    {
        return $this->belongsTo(Criteria::class);
    }
}
