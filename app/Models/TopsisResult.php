<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopsisResult extends Model
{
    protected $fillable = [
        'job_vacancy_id', 'candidate_id', 'ahp_weight_version',
        'distance_positive', 'distance_negative', 'preference_score',
        'rank', 'calculation_snapshot', 'version',
        'calculated_by', 'calculated_at',
    ];

    protected $casts = [
        'distance_positive' => 'decimal:8',
        'distance_negative' => 'decimal:8',
        'preference_score' => 'decimal:8',
        'rank' => 'integer',
        'ahp_weight_version' => 'integer',
        'version' => 'integer',
        'calculation_snapshot' => 'array',
        'calculated_at' => 'datetime',
    ];

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function calculator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }
}
