<?php

namespace App\Livewire\Admin;

use App\Concerns\HasToastNotifications;
use App\Models\Permission;
use App\Models\Role;
use App\Services\AuditLogService;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

class RoleManagement extends Component
{
    use HasToastNotifications;

    public bool $showModal = false;

    public bool $showPermModal = false;

    public bool $showDelete = false;

    public ?int $editingId = null;

    public ?int $deleteId = null;

    public ?int $permRoleId = null;

    public string $name = '';

    public string $displayName = '';

    public string $description = '';

    /** @var array<int> */
    public array $selectedPermissions = [];

    protected AuditLogService $auditLogService;

    public function boot(AuditLogService $auditLogService): void
    {
        $this->auditLogService = $auditLogService;
    }

    #[Computed]
    public function roles()
    {
        return Role::withCount('users')->orderBy('display_name')->get();
    }

    #[Computed]
    public function permissions()
    {
        return Permission::orderBy('module')->orderBy('name')->get()->groupBy('module');
    }

    // ── Role CRUD ─────────────────────────────────────────────────────

    public function create(): void
    {
        $this->checkPermission('role.create');
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit(int $roleId): void
    {
        $this->checkPermission('role.edit');
        $role = Role::findOrFail($roleId);

        $this->editingId = $role->id;
        $this->name = $role->name;
        $this->displayName = $role->display_name;
        $this->description = $role->description ?? '';
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->checkPermission($this->editingId ? 'role.edit' : 'role.create');

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:100', 'alpha_dash',
                Rule::unique('roles', 'name')->ignore($this->editingId),
            ],
            'displayName' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        if ($this->editingId) {
            $role = Role::findOrFail($this->editingId);
            $role->update([
                'name' => $validated['name'],
                'display_name' => $validated['displayName'],
                'description' => $validated['description'],
            ]);
            $this->auditLogService->log(auth()->id(), 'update', 'role', $role);
            $this->toast('Role berhasil diperbarui.');
        } else {
            $role = Role::create([
                'name' => $validated['name'],
                'display_name' => $validated['displayName'],
                'description' => $validated['description'],
            ]);
            $this->auditLogService->log(auth()->id(), 'create', 'role', $role);
            $this->toast('Role berhasil dibuat.');
        }

        $this->showModal = false;
        $this->resetForm();
        unset($this->roles);
    }

    public function confirmDelete(int $roleId): void
    {
        $this->checkPermission('role.delete');
        $this->deleteId = $roleId;
        $this->showDelete = true;
    }

    public function delete(): void
    {
        $this->checkPermission('role.delete');
        $role = Role::withCount('users')->findOrFail($this->deleteId);

        if ($role->users_count > 0) {
            $this->toast('Role masih digunakan oleh pengguna. Pindahkan pengguna terlebih dahulu.', 'danger');
            $this->showDelete = false;

            return;
        }

        $this->auditLogService->log(auth()->id(), 'delete', 'role', $role);
        $role->delete();
        $this->showDelete = false;
        unset($this->roles);
        $this->toast('Role berhasil dihapus.');
    }

    // ── Permission Assignment ─────────────────────────────────────────

    public function managePermissions(int $roleId): void
    {
        $this->checkPermission('role.assign_permission');
        $role = Role::with('permissions')->findOrFail($roleId);

        $this->permRoleId = $roleId;
        $this->selectedPermissions = $role->permissions->pluck('id')->map(fn ($id) => (int) $id)->toArray();
        $this->showPermModal = true;
    }

    public function savePermissions(): void
    {
        $this->checkPermission('role.assign_permission');
        $role = Role::findOrFail($this->permRoleId);

        $this->validate([
            'selectedPermissions' => ['array'],
            'selectedPermissions.*' => ['exists:permissions,id'],
        ]);

        $role->permissions()->sync($this->selectedPermissions);
        $this->auditLogService->log(auth()->id(), 'update_permissions', 'role', $role, null, [
            'permissions' => $this->selectedPermissions,
        ]);

        $this->showPermModal = false;
        $this->toast("Permission untuk role '{$role->display_name}' berhasil diperbarui.");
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
        $this->displayName = '';
        $this->description = '';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.role-management');
    }
}
