<?php

namespace App\Livewire\ManpowerRequest;

use App\Concerns\HasToastNotifications;
use App\Enums\RequestStatus;
use App\Models\Division;
use App\Models\ManpowerRequest;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class RequestList extends Component
{
    use HasToastNotifications, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $divisionFilter = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public string $sortField = 'created_at';

    public string $sortDirection = 'desc';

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

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'desc';
        }
    }

    #[Computed]
    public function requests()
    {
        $user = auth()->user();

        $query = ManpowerRequest::query()
            ->with(['division:id,name,code', 'requester:id,name'])
            ->when($this->search, function ($q) {
                $q->where(function ($q2) {
                    $q2->where('request_number', 'like', "%{$this->search}%")
                        ->orWhere('position_name', 'like', "%{$this->search}%")
                        ->orWhere('title', 'like', "%{$this->search}%");
                });
            })
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->divisionFilter !== '', fn ($q) => $q->where('division_id', $this->divisionFilter))
            ->when($this->dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn ($q) => $q->whereDate('created_at', '<=', $this->dateTo));

        // Role-based visibility
        if ($user->hasRole('requester') && ! $user->hasAnyRole(['admin', 'sdm', 'finance', 'pimpinan'])) {
            $query->where('requested_by', $user->id);
        } elseif ($user->hasRole('finance') && ! $user->hasAnyRole(['admin', 'sdm'])) {
            $query->where('current_approval_step', '>=', 2);
        } elseif ($user->hasRole('pimpinan') && ! $user->hasAnyRole(['admin', 'sdm'])) {
            $query->where('current_approval_step', '>=', 3);
        }

        return $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);
    }

    #[Computed]
    public function divisions()
    {
        return Division::orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function statuses(): array
    {
        return collect(RequestStatus::cases())
            ->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()])
            ->toArray();
    }

    public function render()
    {
        return view('livewire.manpower-request.request-list')
            ->title('Pengajuan Kebutuhan SDM');
    }
}
