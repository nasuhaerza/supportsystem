<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class AuditLogViewer extends Component
{
    use WithPagination;

    public string $search = '';

    public string $module = '';

    public string $action = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    #[Computed]
    public function logs()
    {
        return AuditLog::with('user:id,name,email')
            ->when($this->search, fn ($q) => $q->whereHas('user', fn ($q2) => $q2->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
            )
            )
            ->when($this->module, fn ($q) => $q->where('module', $this->module))
            ->when($this->action, fn ($q) => $q->where('action', $this->action))
            ->when($this->dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn ($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->latest()
            ->paginate(20);
    }

    #[Computed]
    public function availableModules(): array
    {
        return AuditLog::distinct()->pluck('module')->sort()->values()->toArray();
    }

    #[Computed]
    public function availableActions(): array
    {
        return AuditLog::distinct()->pluck('action')->sort()->values()->toArray();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedModule(): void
    {
        $this->resetPage();
    }

    public function updatedAction(): void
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

    public function render()
    {
        abort_unless(auth()->user()->hasPermission('auditlog.view'), 403);

        return view('livewire.admin.audit-log-viewer');
    }
}
