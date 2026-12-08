<?php

namespace App\Livewire\Vacancy;

use App\Concerns\HasToastNotifications;
use App\Enums\VacancyStatus;
use App\Models\Division;
use App\Models\JobVacancy;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class VacancyIndex extends Component
{
    use HasToastNotifications, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $divisionFilter = '';

    public string $categoryFilter = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedDivisionFilter(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function vacancies()
    {
        return JobVacancy::query()
            ->with(['manpowerRequest:id,request_number', 'division:id,name', 'creator:id,name'])
            ->withCount('applications')
            ->when($this->search, fn ($q) => $q->where(fn ($q2) => $q2->where('vacancy_number', 'like', "%{$this->search}%")
                ->orWhere('title', 'like', "%{$this->search}%")
                ->orWhere('position_name', 'like', "%{$this->search}%")
            )
            )
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->divisionFilter !== '', fn ($q) => $q->where('division_id', $this->divisionFilter))
            ->when($this->categoryFilter !== '', fn ($q) => $q->where('job_category', $this->categoryFilter))
            ->latest()
            ->paginate(10);
    }

    #[Computed]
    public function divisions()
    {
        return Division::where('is_active', true)->orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function statuses(): array
    {
        return collect(VacancyStatus::cases())
            ->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()])
            ->toArray();
    }

    public function render()
    {
        abort_unless(auth()->user()->hasAnyRole(['admin', 'sdm']), 403);

        return view('livewire.vacancy.vacancy-index')->title('Lowongan');
    }
}
