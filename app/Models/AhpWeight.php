<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AhpWeight extends Model
{
    protected $fillable = [
        'job_vacancy_id', 'criteria_id', 'weight',
        'lambda_max', 'consistency_index', 'consistency_ratio',
        'version', 'is_active', 'calculated_by', 'calculated_at',
    ];

    protected $casts = [
        'weight' => 'decimal:8',
        'lambda_max' => 'decimal:8',
        'consistency_index' => 'decimal:8',
        'consistency_ratio' => 'decimal:8',
        'version' => 'integer',
        'is_active' => 'boolean',
        'calculated_at' => 'datetime',
    ];

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }

    public function criteria(): BelongsTo
    {
        return $this->belongsTo(Criteria::class);
    }

    public function calculator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }
}
