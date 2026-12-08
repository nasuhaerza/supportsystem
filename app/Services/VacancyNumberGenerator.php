<?php

namespace App\Services;

use App\Models\JobVacancy;
use Illuminate\Support\Facades\DB;

class VacancyNumberGenerator
{
    public function generate(): string
    {
        $year = now()->year;

        return DB::transaction(function () use ($year) {
            $lastNumber = JobVacancy::query()
                ->lockForUpdate()
                ->where('vacancy_number', 'like', "VAC-{$year}-%")
                ->orderByDesc('vacancy_number')
                ->value('vacancy_number');

            $seq = 1;
            if ($lastNumber !== null && preg_match('/VAC-\d{4}-(\d{4})$/', $lastNumber, $m)) {
                $seq = (int) $m[1] + 1;
            }

            return sprintf('VAC-%d-%04d', $year, $seq);
        });
    }
}
