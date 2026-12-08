<?php

namespace App\Livewire\Admin;

use App\Concerns\HasToastNotifications;
use App\Models\Division;
use App\Services\AuditLogService;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class DivisionManagement extends Component
{
    use HasToastNotifications, WithPagination;

    public string $search = '';

    public bool $showModal = false;

    public bool $showDelete = false;

    public ?int $editingId = null;

    public ?int $deleteId = null;

    public string $name = '';

    public string $code = '';

    public string $description = '';

    public bool $isActive = true;

    public ?int $parentId = null;

    protected AuditLogService $auditLogService;

    public function boot(AuditLogService $auditLogService): void
    {
        $this->auditLogService = $auditLogService;
    }

    #[Computed]
    public function divisions()
    {
        return Division::withCount('users')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('code', 'like', "%{$this->search}%")
            )
            ->latest()
            ->paginate(15);
    }

    #[Computed]
    public function parentDivisions()
    {
        return Division::where('is_active', true)
            ->when($this->editingId, fn ($q) => $q->where('id', '!=', $this->editingId))
            ->orderBy('name')
            ->get();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    // ── CRUD ─────────────────────────────────────────────────────────

    public function create(): void
    {
        $this->checkPermission('division.create');
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit(int $divisionId): void
    {
        $this->checkPermission('division.edit');
        $division = Division::findOrFail($divisionId);

        $this->editingId = $division->id;
        $this->name = $division->name;
        $this->code = $division->code;
        $this->description = $division->description ?? '';
        $this->isActive = $division->is_active;
        $this->parentId = $division->parent_id;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->checkPermission($this->editingId ? 'division.edit' : 'division.create');

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:200'],
            'code' => ['required', 'string', 'max:50', 'alpha_dash',
                Rule::unique('divisions', 'code')->ignore($this->editingId)->whereNull('deleted_at'),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'isActive' => ['boolean'],
            'parentId' => ['nullable', 'exists:divisions,id'],
        ], [], [
            'name' => 'nama divisi',
            'code' => 'kode divisi',
        ]);

        $data = [
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'description' => $validated['description'],
            'is_active' => $validated['isActive'],
            'parent_id' => $validated['parentId'],
        ];

        if ($this->editingId) {
            $division = Division::findOrFail($this->editingId);
            $division->update($data);
            $this->auditLogService->log(auth()->id(), 'update', 'division', $division);
            $this->toast('Divisi berhasil diperbarui.');
        } else {
            $division = Division::create($data);
            $this->auditLogService->log(auth()->id(), 'create', 'division', $division);
            $this->toast('Divisi berhasil dibuat.');
        }

        $this->showModal = false;
        $this->resetForm();
        unset($this->divisions);
    }

    public function confirmDelete(int $divisionId): void
    {
        $this->checkPermission('division.delete');
        $this->deleteId = $divisionId;
        $this->showDelete = true;
    }

    public function delete(): void
    {
        $this->checkPermission('division.delete');
        $division = Division::withCount('users')->findOrFail($this->deleteId);

        if ($division->users_count > 0) {
            $this->toast('Divisi masih memiliki anggota. Pindahkan pengguna terlebih dahulu.', 'danger');
            $this->showDelete = false;

            return;
        }

        $this->auditLogService->log(auth()->id(), 'delete', 'division', $division);
        $division->delete();

        $this->showDelete = false;
        unset($this->divisions);
        $this->toast('Divisi berhasil dihapus.');
    }

    public function toggleActive(int $divisionId): void
    {
        $this->checkPermission('division.edit');
        $division = Division::findOrFail($divisionId);
        $division->update(['is_active' => ! $division->is_active]);
        $division->refresh();
        $this->auditLogService->log(auth()->id(), $division->is_active ? 'activate' : 'deactivate', 'division', $division);
        $this->toast($division->is_active ? 'Divisi diaktifkan.' : 'Divisi dinonaktifkan.');
    }

    // ── Helpers ───────────────────────────────────────────────────────

    private function checkPermission(string $permission): void
    {
        abort_unless(auth()->user()->hasPermission($permission), 403);
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->code = '';
        $this->description = '';
        $this->isActive = true;
        $this->parentId = null;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.division-management');
    }
}
