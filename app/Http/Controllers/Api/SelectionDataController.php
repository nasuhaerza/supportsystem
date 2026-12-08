<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobVacancy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SelectionDataController extends Controller
{
    /**
     * Returns JSON data for Chart.js visualization
     */
    public function preferenceScores(Request $request, JobVacancy $vacancy): JsonResponse
    {
        Gate::authorize('view', $vacancy);

        $results = $vacancy->latestTopsisResults()
            ->with('candidate:id,full_name')
            ->limit(10)
            ->get();

        return response()->json([
            'labels' => $results->pluck('candidate.full_name')->toArray(),
            'scores' => $results->pluck('preference_score')->toArray(),
            'ranks' => $results->pluck('rank')->toArray(),
        ]);
    }
}
