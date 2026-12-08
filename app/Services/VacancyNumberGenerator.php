<?php

namespace App\Services;

use App\Models\JobVacancy;

class VacancyNumberGenerator
{
    public function generate(): string
    {
        $year = now()->year;
        $last = JobVacancy::whereYear('created_at', $year)->max('id') ?? 0;
        $seq = str_pad($last + 1, 4, '0', STR_PAD_LEFT);

        return "VAC-{$year}-{$seq}";
    }
}
