<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AhpComparison extends Model
{
    protected $fillable = [
        'job_vacancy_id', 'criteria_i_id', 'criteria_j_id', 'value', 'version',
    ];

    protected $casts = [
        'value' => 'decimal:4',
        'version' => 'integer',
    ];

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }

    public function criteriaI(): BelongsTo
    {
        return $this->belongsTo(Criteria::class, 'criteria_i_id');
    }

    public function criteriaJ(): BelongsTo
    {
        return $this->belongsTo(Criteria::class, 'criteria_j_id');
    }
}
