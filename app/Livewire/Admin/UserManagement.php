<?php

namespace App\Livewire\Admin;

use App\Concerns\HasToastNotifications;
use App\Models\Division;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use HasToastNotifications, WithPagination;

    // Filters
    public string $search = '';

    public string $roleFilter = '';

    public string $divisionFilter = '';

    public string $statusFilter = '';

    // Modal state
    public bool $showModal = false;

    public bool $showDelete = false;

    // Form fields
    public ?int $editingId = null;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public ?int $divisionId = null;

    public ?int $roleId = null;

    public bool $isActive = true;

    // Delete target
    public ?int $deleteId = null;

    protected AuditLogService $auditLogService;

    public function boot(AuditLogService $auditLogService): void
    {
        $this->auditLogService = $auditLogService;
    }

    // ── Computed ─────────────────────────────────────────────────────

    #[Computed]
    public function users()
    {
        return User::query()
            ->with(['roles', 'division'])
            ->when($this->search, fn ($q) => $q->where(fn ($q2) => $q2->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
            )
            )
            ->when($this->roleFilter, fn ($q) => $q->whereHas('roles', fn ($q2) => $q2->where('roles.id', $this->roleFilter))
            )
            ->when($this->divisionFilter, fn ($q) => $q->where('division_id', $this->divisionFilter)
            )
            ->when($this->statusFilter !== '', fn ($q) => $q->where('is_active', (bool) $this->statusFilter)
            )
            ->latest()
            ->paginate(15);
    }

    #[Computed]
    public function roles()
    {
        return Role::orderBy('display_name')->get();
    }

    #[Computed]
    public function divisions()
    {
        return Division::where('is_active', true)->orderBy('name')->get();
    }

    // ── Lifecycle ─────────────────────────────────────────────────────

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRoleFilter(): void
    {
        $this->resetPage();
    }

    public function updatedDivisionFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    // ── Actions ───────────────────────────────────────────────────────

    public function create(): void
    {
        $this->checkPermission('user.create');
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit(int $userId): void
    {
        $this->checkPermission('user.edit');
        $user = User::query()->with('roles')->findOrFail($userId);

        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = '';
        $this->divisionId = $user->division_id;
        $this->roleId = $user->roles->first()?->getAttribute('id');
        $this->isActive = $user->is_active;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->checkPermission($this->editingId ? 'user.edit' : 'user.create');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->editingId)->whereNull('deleted_at')],
            'divisionId' => ['nullable', 'exists:divisions,id'],
            'roleId' => ['nullable', 'exists:roles,id'],
            'isActive' => ['boolean'],
        ];

        if (! $this->editingId) {
            $rules['password'] = ['required', 'string', 'min:8'];
        } elseif ($this->password) {
            $rules['password'] = ['nullable', 'string', 'min:8'];
        }

        $validated = $this->validate($rules, [], [
            'name' => 'nama',
            'email' => 'email',
            'divisionId' => 'divisi',
            'roleId' => 'role',
            'isActive' => 'status',
        ]);

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);
            $old = $user->toArray();

            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'division_id' => $validated['divisionId'],
                'is_active' => $validated['isActive'],
            ];

            if ($this->password) {
                $data['password'] = Hash::make($this->password);
            }

            $user->update($data);

            // Sync role (single role per user for now)
            if ($validated['roleId']) {
                // Prevent self-privilege escalation: cannot assign admin to self unless already admin
                if (! auth()->user()->hasRole('admin')) {
                    $this->addError('roleId', 'Tidak dapat mengubah role sendiri.');

                    return;
                }
                $user->roles()->sync([$validated['roleId'] => [
                    'assigned_by' => auth()->id(),
                    'assigned_at' => now(),
                ]]);
            }

            $this->auditLogService->log(auth()->id(), 'update', 'user', $user, $old, $user->fresh()->toArray());

            $this->toast('Pengguna berhasil diperbarui.');
        } else {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'division_id' => $validated['divisionId'],
                'is_active' => $validated['isActive'],
            ]);

            if ($validated['roleId']) {
                $user->roles()->attach($validated['roleId'], [
                    'assigned_by' => auth()->id(),
                    'assigned_at' => now(),
                ]);
            }

            $this->auditLogService->log(auth()->id(), 'create', 'user', $user, null, $user->toArray());

            $this->toast('Pengguna berhasil dibuat.');
        }

        $this->showModal = false;
        $this->resetForm();
        unset($this->users);
    }

    public function confirmDelete(int $userId): void
    {
        $this->checkPermission('user.delete');
        // Prevent deleting last admin
        $user = User::with('roles')->findOrFail($userId);
        if ($user->hasRole('admin')) {
            $adminCount = User::whereHas('roles', fn ($q) => $q->where('name', 'admin'))
                ->where('is_active', true)
                ->count();
            if ($adminCount <= 1) {
                $this->toast('Tidak dapat menghapus administrator terakhir.', 'danger');

                return;
            }
        }

        $this->deleteId = $userId;
        $this->showDelete = true;
    }

    public function delete(): void
    {
        $this->checkPermission('user.delete');

        if (! $this->deleteId) {
            return;
        }

        $user = User::findOrFail($this->deleteId);

        // Guard: cannot delete last active admin
        if ($user->hasRole('admin')) {
            $adminCount = User::whereHas('roles', fn ($q) => $q->where('name', 'admin'))
                ->where('is_active', true)
                ->count();
            if ($adminCount <= 1) {
                $this->toast('Tidak dapat menghapus administrator terakhir.', 'danger');
                $this->showDelete = false;

                return;
            }
        }

        $this->auditLogService->log(auth()->id(), 'delete', 'user', $user);
        $user->delete();

        $this->showDelete = false;
        $this->deleteId = null;
        $this->toast('Pengguna berhasil dihapus.');
    }

    public function toggleActive(int $userId): void
    {
        $this->checkPermission('user.activate');
        $user = User::findOrFail($userId);

        if ($user->id === auth()->id()) {
            $this->toast('Tidak dapat menonaktifkan akun sendiri.', 'danger');

            return;
        }

        $newStatus = ! $user->is_active;
        $user->update(['is_active' => $newStatus]);
        $user->refresh();
        $this->auditLogService->log(auth()->id(), $user->is_active ? 'activate' : 'deactivate', 'user', $user);
        $this->toast($user->is_active ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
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
        $this->email = '';
        $this->password = '';
        $this->divisionId = null;
        $this->roleId = null;
        $this->isActive = true;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.user-management');
    }
}
