<?php

namespace App\Livewire\Vacancy;

use App\Concerns\HasToastNotifications;
use App\Enums\CandidateStatus;
use App\Models\JobVacancy;
use App\Services\RecruitmentService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class VacancyShow extends Component
{
    use HasToastNotifications, WithPagination;

    public JobVacancy $vacancy;

    public bool $showCloseModal = false;

    public bool $showCancelModal = false;

    public string $statusReason = '';

    public function mount(JobVacancy $vacancy): void
    {
        Gate::authorize('view', $vacancy);
        $this->vacancy = $vacancy->load([
            'manpowerRequest.division',
            'division',
            'creator:id,name',
            'statusHistories.changer:id,name',
        ]);
    }

    public function publish(RecruitmentService $service): void
    {
        Gate::authorize('publish', $this->vacancy);

        try {
            $service->publishVacancy($this->vacancy, auth()->user());
            $this->toast('Lowongan dipublikasikan.');
            $this->redirectRoute('vacancies.show', $this->vacancy, navigate: true);
        } catch (\Throwable $e) {
            $this->toast($e->getMessage(), 'danger');
        }
    }

    public function confirmClose(): void
    {
        Gate::authorize('close', $this->vacancy);
        $this->showCloseModal = true;
    }

    public function close(RecruitmentService $service): void
    {
        Gate::authorize('close', $this->vacancy);

        try {
            $service->closeVacancy($this->vacancy, auth()->user(), $this->statusReason ?: null);
            $this->showCloseModal = false;
            $this->toast('Lowongan ditutup.');
            $this->redirectRoute('vacancies.show', $this->vacancy, navigate: true);
        } catch (\Throwable $e) {
            $this->showCloseModal = false;
            $this->toast($e->getMessage(), 'danger');
        }
    }

    public function confirmCancel(): void
    {
        Gate::authorize('cancel', $this->vacancy);
        $this->showCancelModal = true;
    }

    public function cancel(RecruitmentService $service): void
    {
        Gate::authorize('cancel', $this->vacancy);

        $this->validate(['statusReason' => ['required', 'string', 'min:5', 'max:500']], [
            'statusReason.required' => 'Alasan pembatalan wajib diisi.',
        ]);

        try {
            $service->cancelVacancy($this->vacancy, auth()->user(), $this->statusReason);
            $this->showCancelModal = false;
            $this->toast('Lowongan dibatalkan.');
            $this->redirectRoute('vacancies.show', $this->vacancy, navigate: true);
        } catch (\Throwable $e) {
            $this->showCancelModal = false;
            $this->toast($e->getMessage(), 'danger');
        }
    }

    #[Computed]
    public function applications()
    {
        return $this->vacancy->applications()
            ->with(['candidate:id,full_name,email,last_education,years_of_experience', 'statusChanger:id,name'])
            ->latest('applied_at')
            ->paginate(10, ['*'], 'applicants');
    }

    #[Computed]
    public function statusCounts(): array
    {
        $counts = $this->vacancy->applications()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $result = [];
        foreach (CandidateStatus::cases() as $case) {
            $count = $counts[$case->value] ?? 0;
            if ($count > 0) {
                $result[] = ['label' => $case->label(), 'count' => $count, 'color' => $case->badgeColor()];
            }
        }

        return $result;
    }

    public function render()
    {
        return view('livewire.vacancy.vacancy-show')
            ->title($this->vacancy->vacancy_number);
    }
}
