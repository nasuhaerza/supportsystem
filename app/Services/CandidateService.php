<?php

namespace App\Services;

use App\Enums\CandidateStatus;
use App\Exceptions\InvalidWorkflowStateException;
use App\Models\Candidate;
use App\Models\CandidateApplication;
use App\Models\JobVacancy;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CandidateService
{
    /**
     * Create a candidate profile (not yet linked to a vacancy).
     *
     * @param  array<string, mixed>  $data
     */
    public function createCandidate(User $creator, array $data): Candidate
    {
        return DB::transaction(function () use ($creator, $data) {
            return Candidate::create([
                ...$data,
                'created_by' => $creator->id,
                'registered_at' => now(),
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateCandidate(Candidate $candidate, array $data): Candidate
    {
        DB::transaction(fn () => $candidate->update($data));

        return $candidate->fresh();
    }

    /**
     * Register (apply) a candidate to a vacancy.
     * Returns the new CandidateApplication.
     */
    public function applyToVacancy(Candidate $candidate, JobVacancy $vacancy, User $actor): CandidateApplication
    {
        if (! $vacancy->isAcceptingCandidates()) {
            throw new InvalidWorkflowStateException(
                "Lowongan \"{$vacancy->title}\" tidak sedang menerima pendaftar (status: {$vacancy->status->label()})."
            );
        }

        // Prevent duplicate application
        $existing = CandidateApplication::where('candidate_id', $candidate->id)
            ->where('job_vacancy_id', $vacancy->id)
            ->withTrashed()
            ->first();

        if ($existing !== null) {
            throw new InvalidWorkflowStateException(
                'Kandidat sudah terdaftar pada lowongan ini.'
            );
        }

        return DB::transaction(function () use ($candidate, $vacancy, $actor) {
            return CandidateApplication::create([
                'candidate_id' => $candidate->id,
                'job_vacancy_id' => $vacancy->id,
                'status' => CandidateStatus::Registered,
                'status_changed_by' => $actor->id,
                'status_changed_at' => now(),
                'applied_at' => now(),
            ]);
        });
    }

    /**
     * Soft-delete (archive) a candidate and their applications.
     */
    public function archiveCandidate(Candidate $candidate): void
    {
        DB::transaction(function () use ($candidate) {
            $candidate->applications()->delete();
            $candidate->delete();
        });
    }
}
