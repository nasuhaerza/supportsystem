<?php

namespace App\Services;

use App\Enums\RequestStatus;
use App\Enums\VacancyStatus;
use App\Exceptions\InvalidWorkflowStateException;
use App\Models\JobVacancy;
use App\Models\ManpowerRequest;
use App\Models\User;
use App\Models\VacancyStatusHistory;
use Illuminate\Support\Facades\DB;

class RecruitmentService
{
    public function __construct(
        private readonly VacancyNumberGenerator $numberGenerator
    ) {}

    /**
     * Create a new vacancy (draft) from a fully-approved manpower request.
     *
     * @param  array<string, mixed>  $data
     */
    public function createVacancy(ManpowerRequest $request, User $creator, array $data): JobVacancy
    {
        $this->assertApproved($request);

        return DB::transaction(function () use ($request, $creator, $data) {
            $vacancy = JobVacancy::create([
                ...$data,
                'vacancy_number' => $this->numberGenerator->generate(),
                'manpower_request_id' => $request->id,
                'division_id' => $data['division_id'] ?? $request->division_id,
                'created_by' => $creator->id,
                'status' => VacancyStatus::Draft,
            ]);

            VacancyStatusHistory::create([
                'job_vacancy_id' => $vacancy->id,
                'from_status' => null,
                'to_status' => VacancyStatus::Draft->value,
                'reason' => 'Lowongan dibuat.',
                'changed_by' => $creator->id,
                'changed_at' => now(),
            ]);

            return $vacancy->fresh(['manpowerRequest', 'division', 'creator']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateVacancy(JobVacancy $vacancy, User $updater, array $data): JobVacancy
    {
        if (! $vacancy->isEditable()) {
            throw new InvalidWorkflowStateException(
                "Lowongan berstatus {$vacancy->status->label()} tidak dapat diubah."
            );
        }

        DB::transaction(fn () => $vacancy->update($data));

        return $vacancy->fresh();
    }

    public function publishVacancy(JobVacancy $vacancy, User $actor, ?string $reason = null): JobVacancy
    {
        return $this->transition($vacancy, $actor, VacancyStatus::Published, $reason ?? 'Lowongan dipublikasikan.');
    }

    public function closeVacancy(JobVacancy $vacancy, User $actor, ?string $reason = null): JobVacancy
    {
        return $this->transition($vacancy, $actor, VacancyStatus::Closed, $reason ?? 'Lowongan ditutup.');
    }

    public function cancelVacancy(JobVacancy $vacancy, User $actor, string $reason): JobVacancy
    {
        if (blank($reason)) {
            throw new InvalidWorkflowStateException('Alasan pembatalan wajib diisi.');
        }

        return $this->transition($vacancy, $actor, VacancyStatus::Cancelled, $reason);
    }

    // ── Internals ──────────────────────────────────────────────────────

    private function transition(JobVacancy $vacancy, User $actor, VacancyStatus $to, string $reason): JobVacancy
    {
        $allowed = match ($vacancy->status) {
            VacancyStatus::Draft => [VacancyStatus::Published, VacancyStatus::Cancelled],
            VacancyStatus::Published => [VacancyStatus::Closed, VacancyStatus::Cancelled],
            default => [],
        };

        if (! in_array($to, $allowed, true)) {
            throw new InvalidWorkflowStateException(
                "Tidak dapat mengubah status dari {$vacancy->status->label()} ke {$to->label()}."
            );
        }

        return DB::transaction(function () use ($vacancy, $actor, $to, $reason) {
            $from = $vacancy->status;

            $extra = [];
            if ($to === VacancyStatus::Published) {
                $extra['published_at'] = now();
                if ($vacancy->open_date === null) {
                    $extra['open_date'] = now()->toDateString();
                }
            } elseif ($to === VacancyStatus::Closed) {
                $extra['closed_at'] = now();
                if ($vacancy->close_date === null) {
                    $extra['close_date'] = now()->toDateString();
                }
            }

            $vacancy->update(array_merge(['status' => $to], $extra));

            VacancyStatusHistory::create([
                'job_vacancy_id' => $vacancy->id,
                'from_status' => $from->value,
                'to_status' => $to->value,
                'reason' => $reason,
                'changed_by' => $actor->id,
                'changed_at' => now(),
            ]);

            return $vacancy->fresh();
        });
    }

    private function assertApproved(ManpowerRequest $request): void
    {
        if ($request->status !== RequestStatus::FullyApproved) {
            throw new InvalidWorkflowStateException(
                'Lowongan hanya dapat dibuat dari pengajuan yang telah mendapat persetujuan penuh.'
            );
        }
    }
}
