<?php

namespace App\Services;

use App\Enums\CriteriaType;
use App\Models\AhpWeight;
use App\Models\CandidateAssessment;
use App\Models\JobVacancy;
use App\Models\TopsisResult;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TOPSISCalculationService
{
    public function calculate(JobVacancy $vacancy, User $calculatedBy, ?int $weightVersion = null): Collection
    {
        // Load active AHP weights
        $weightsQuery = AhpWeight::where('job_vacancy_id', $vacancy->id);
        $weightsQuery = $weightVersion
            ? $weightsQuery->where('version', $weightVersion)
            : $weightsQuery->where('is_active', true);

        $weights = $weightsQuery->get()->keyBy('criteria_id');
        $criteriaIds = $weights->keys()->toArray();

        // Load assessments for all candidates in this vacancy
        $assessments = CandidateAssessment::where('job_vacancy_id', $vacancy->id)
            ->whereIn('criteria_id', $criteriaIds)
            ->get();

        $candidateIds = $assessments->pluck('candidate_id')->unique()->values()->toArray();

        // Build decision matrix [candidateId][criteriaId] = raw_value
        $matrix = [];
        foreach ($assessments as $assessment) {
            $matrix[$assessment->candidate_id][$assessment->criteria_id] = (float) $assessment->raw_value;
        }

        $normalized = $this->normalizeMatrix($matrix, $candidateIds, $criteriaIds);
        $weighted = $this->applyWeights($normalized, $candidateIds, $criteriaIds, $weights);
        $ideals = $this->computeIdealSolutions($weighted, $criteriaIds, $weights);
        $distances = $this->computeDistances($weighted, $candidateIds, $criteriaIds, $ideals);
        $scores = $this->computePreferenceScores($distances, $candidateIds);
        $ranked = $this->rankCandidates($scores);

        $usedVersion = $weights->first()?->version ?? 1;
        $this->saveResults($vacancy, $ranked, $ideals, $usedVersion, $calculatedBy);

        return $ranked;
    }

    private function normalizeMatrix(array $matrix, array $candidateIds, array $criteriaIds): array
    {
        $normalized = [];

        foreach ($criteriaIds as $cId) {
            $sumOfSquares = 0.0;
            foreach ($candidateIds as $candId) {
                $val = $matrix[$candId][$cId] ?? 0.0;
                $sumOfSquares += $val ** 2;
            }
            $norm = sqrt($sumOfSquares);

            foreach ($candidateIds as $candId) {
                $val = $matrix[$candId][$cId] ?? 0.0;
                $normalized[$candId][$cId] = $norm > 0 ? $val / $norm : 0.0;
            }
        }

        return $normalized;
    }

    private function applyWeights(array $normalized, array $candidateIds, array $criteriaIds, Collection $weights): array
    {
        $weighted = [];
        foreach ($candidateIds as $candId) {
            foreach ($criteriaIds as $cId) {
                $w = (float) ($weights[$cId]->weight ?? 0.0);
                $weighted[$candId][$cId] = $normalized[$candId][$cId] * $w;
            }
        }

        return $weighted;
    }

    private function computeIdealSolutions(array $weighted, array $criteriaIds, Collection $weights): array
    {
        $positive = [];
        $negative = [];

        foreach ($criteriaIds as $cId) {
            $values = array_column($weighted, $cId);
            $type = $weights[$cId]->criteria->criteria_type ?? CriteriaType::Benefit;

            if ($type === CriteriaType::Benefit) {
                $positive[$cId] = max($values);
                $negative[$cId] = min($values);
            } else {
                $positive[$cId] = min($values);
                $negative[$cId] = max($values);
            }
        }

        return ['positive' => $positive, 'negative' => $negative];
    }

    private function computeDistances(array $weighted, array $candidateIds, array $criteriaIds, array $ideals): array
    {
        $distances = [];
        foreach ($candidateIds as $candId) {
            $dPlus = 0.0;
            $dMinus = 0.0;
            foreach ($criteriaIds as $cId) {
                $v = $weighted[$candId][$cId];
                $dPlus += ($v - $ideals['positive'][$cId]) ** 2;
                $dMinus += ($v - $ideals['negative'][$cId]) ** 2;
            }
            $distances[$candId] = [
                'positive' => sqrt($dPlus),
                'negative' => sqrt($dMinus),
            ];
        }

        return $distances;
    }

    private function computePreferenceScores(array $distances, array $candidateIds): array
    {
        $scores = [];
        foreach ($candidateIds as $candId) {
            $dPlus = $distances[$candId]['positive'];
            $dMinus = $distances[$candId]['negative'];
            $total = $dPlus + $dMinus;
            $scores[$candId] = [
                'distance_positive' => $dPlus,
                'distance_negative' => $dMinus,
                'preference_score' => $total > 0 ? $dMinus / $total : 0.0,
            ];
        }

        return $scores;
    }

    private function rankCandidates(array $scores): Collection
    {
        $ranked = collect($scores)
            ->sortByDesc('preference_score')
            ->values()
            ->map(function ($data, $index) {
                return array_merge($data, ['rank' => $index + 1]);
            });

        // Re-key by candidate_id
        $result = collect();
        foreach ($scores as $candId => $data) {
            $rank = $ranked->first(fn ($r) => $r === array_merge($data, ['rank' => $ranked->search($data) + 1]));
            $result->put($candId, $data);
        }

        return collect($scores)
            ->map(fn ($data, $candId) => array_merge(['candidate_id' => $candId], $data))
            ->sortByDesc('preference_score')
            ->values()
            ->map(fn ($item, $index) => array_merge($item, ['rank' => $index + 1]));
    }

    private function saveResults(
        JobVacancy $vacancy,
        Collection $ranked,
        array $ideals,
        int $weightVersion,
        User $calculatedBy
    ): void {
        DB::transaction(function () use ($vacancy, $ranked, $ideals, $weightVersion, $calculatedBy) {
            $nextVersion = (TopsisResult::where('job_vacancy_id', $vacancy->id)->max('version') ?? 0) + 1;

            foreach ($ranked as $item) {
                TopsisResult::create([
                    'job_vacancy_id' => $vacancy->id,
                    'candidate_id' => $item['candidate_id'],
                    'ahp_weight_version' => $weightVersion,
                    'distance_positive' => $item['distance_positive'],
                    'distance_negative' => $item['distance_negative'],
                    'preference_score' => $item['preference_score'],
                    'rank' => $item['rank'],
                    'calculation_snapshot' => json_encode([
                        'ideal_positive' => $ideals['positive'],
                        'ideal_negative' => $ideals['negative'],
                    ]),
                    'version' => $nextVersion,
                    'calculated_by' => $calculatedBy->id,
                    'calculated_at' => now(),
                ]);
            }
        });
    }
}
