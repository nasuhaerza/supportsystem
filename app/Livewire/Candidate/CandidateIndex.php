<?php

namespace App\Livewire\Candidate;

use App\Concerns\HasToastNotifications;
use App\Enums\CandidateStatus;
use App\Enums\EducationLevel;
use App\Models\Candidate;
use App\Models\JobVacancy;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class CandidateIndex extends Component
{
    use HasToastNotifications, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $educationFilter = '';

    public string $vacancyFilter = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedEducationFilter(): void
    {
        $this->resetPage();
    }

    public function updatedVacancyFilter(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function candidates()
    {
        return Candidate::query()
            ->withCount('applications')
            ->with(['applications.vacancy:id,vacancy_number,title'])
            ->when($this->search, fn ($q) => $q->where(fn ($q2) => $q2->where('full_name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
                ->orWhere('phone', 'like', "%{$this->search}%")
            )
            )
            ->when($this->educationFilter !== '', fn ($q) => $q->where('last_education', $this->educationFilter)
            )
            ->when($this->vacancyFilter !== '', function ($q) {
                $q->whereHas('applications', fn ($q2) => $q2->where('job_vacancy_id', $this->vacancyFilter)
                );
            })
            ->when($this->statusFilter !== '', function ($q) {
                $q->whereHas('applications', fn ($q2) => $q2->where('status', $this->statusFilter)
                );
            })
            ->latest()
            ->paginate(10);
    }

    #[Computed]
    public function vacancies()
    {
        return JobVacancy::where('status', 'published')
            ->orderBy('title')
            ->get(['id', 'vacancy_number', 'title']);
    }

    #[Computed]
    public function statuses(): array
    {
        return collect(CandidateStatus::cases())
            ->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()])
            ->toArray();
    }

    #[Computed]
    public function educationLevels(): array
    {
        return collect(EducationLevel::cases())
            ->map(fn ($l) => ['value' => $l->value, 'label' => $l->label()])
            ->toArray();
    }

    public function render()
    {
        abort_unless(auth()->user()->hasAnyRole(['admin', 'sdm']), 403);

        return view('livewire.candidate.candidate-index')->title('Kandidat');
    }
}
