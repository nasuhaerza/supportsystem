<?php

namespace App\Models;

use App\Enums\CriteriaInputType;
use App\Enums\CriteriaType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Criteria extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'code', 'description',
        'criteria_type', 'input_type', 'unit',
        'is_global', 'created_by',
    ];

    protected $casts = [
        'criteria_type' => CriteriaType::class,
        'input_type' => CriteriaInputType::class,
        'is_global' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function subcriteria(): HasMany
    {
        return $this->hasMany(Subcriteria::class)->orderBy('sort_order');
    }

    public function vacancies(): BelongsToMany
    {
        return $this->belongsToMany(JobVacancy::class, 'job_criteria')
            ->withPivot('is_active', 'sort_order')
            ->withTimestamps();
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(CandidateAssessment::class);
    }

    public function ahpWeights(): HasMany
    {
        return $this->hasMany(AhpWeight::class);
    }
}
