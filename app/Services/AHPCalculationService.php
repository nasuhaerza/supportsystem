<?php

namespace App\Services;

use App\Exceptions\InconsistentAHPMatrixException;
use App\Models\AhpWeight;
use App\Models\JobVacancy;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AHPCalculationService
{
    /**
     * Random Index table (Saaty) for n = 1..10
     */
    private const RANDOM_INDEX = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
    ];

    /**
     * @param  array<int, array<int, float>>  $matrix  Square pairwise comparison matrix (criteriaId => [criteriaId => value])
     * @param  array<int>  $criteriaIds  Ordered list of criteria IDs matching matrix rows/cols
     */
    public function calculate(
        JobVacancy $vacancy,
        array $matrix,
        array $criteriaIds,
        User $calculatedBy
    ): array {
        $n = count($criteriaIds);

        $normalized = $this->normalizeMatrix($matrix, $n);
        $weights = $this->computePriorityVector($normalized, $n);
        $lambdaMax = $this->computeLambdaMax($matrix, $weights, $n);
        $ci = $this->computeCI($lambdaMax, $n);
        $cr = $this->computeCR($ci, $n);

        if ($cr > 0.1) {
            throw new InconsistentAHPMatrixException(round($cr, 4));
        }

        $this->saveWeights($vacancy, $criteriaIds, $weights, $lambdaMax, $ci, $cr, $calculatedBy);

        return [
            'weights' => array_combine($criteriaIds, $weights),
            'lambda_max' => $lambdaMax,
            'consistency_index' => $ci,
            'consistency_ratio' => $cr,
        ];
    }

    private function normalizeMatrix(array $matrix, int $n): array
    {
        // Sum each column
        $colSums = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        // Divide each element by its column sum
        $normalized = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normalized[$i][$j] = $colSums[$j] > 0
                    ? $matrix[$i][$j] / $colSums[$j]
                    : 0;
            }
        }

        return $normalized;
    }

    private function computePriorityVector(array $normalized, int $n): array
    {
        $weights = [];
        for ($i = 0; $i < $n; $i++) {
            $weights[$i] = array_sum($normalized[$i]) / $n;
        }

        return $weights;
    }

    private function computeLambdaMax(array $matrix, array $weights, int $n): float
    {
        $lambdaMax = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $weighted = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $weighted += $matrix[$i][$j] * $weights[$j];
            }
            $lambdaMax += ($weights[$i] > 0) ? $weighted / $weights[$i] : 0;
        }

        return $lambdaMax / $n;
    }

    private function computeCI(float $lambdaMax, int $n): float
    {
        return $n > 1 ? ($lambdaMax - $n) / ($n - 1) : 0.0;
    }

    private function computeCR(float $ci, int $n): float
    {
        $ri = self::RANDOM_INDEX[$n] ?? 1.49;

        return $ri > 0 ? $ci / $ri : 0.0;
    }

    private function saveWeights(
        JobVacancy $vacancy,
        array $criteriaIds,
        array $weights,
        float $lambdaMax,
        float $ci,
        float $cr,
        User $calculatedBy
    ): void {
        DB::transaction(function () use ($vacancy, $criteriaIds, $weights, $lambdaMax, $ci, $cr, $calculatedBy) {
            // Deactivate previous versions
            AhpWeight::where('job_vacancy_id', $vacancy->id)
                ->update(['is_active' => false]);

            $nextVersion = (AhpWeight::where('job_vacancy_id', $vacancy->id)->max('version') ?? 0) + 1;

            foreach ($criteriaIds as $index => $criteriaId) {
                AhpWeight::create([
                    'job_vacancy_id' => $vacancy->id,
                    'criteria_id' => $criteriaId,
                    'weight' => $weights[$index],
                    'lambda_max' => $lambdaMax,
                    'consistency_index' => $ci,
                    'consistency_ratio' => $cr,
                    'version' => $nextVersion,
                    'is_active' => true,
                    'calculated_by' => $calculatedBy->id,
                    'calculated_at' => now(),
                ]);
            }
        });
    }
}
