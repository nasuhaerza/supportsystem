<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl">Role & Permission</flux:heading>
            <flux:subheading>Kelola role dan kewenangan akses setiap pengguna.</flux:subheading>
        </div>
        @if(auth()->user()->hasPermission('role.create'))
            <flux:button icon="plus" variant="primary" wire:click="create">Tambah Role</flux:button>
        @endif
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Role</flux:table.column>
            <flux:table.column>Slug</flux:table.column>
            <flux:table.column>Pengguna</flux:table.column>
            <flux:table.column>Deskripsi</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse($this->roles as $role)
                <flux:table.row :key="$role->id">
                    <flux:table.cell class="font-medium">{{ $role->display_name }}</flux:table.cell>
                    <flux:table.cell>
                        <code class="rounded bg-zinc-100 px-1.5 py-0.5 text-xs dark:bg-zinc-700">{{ $role->name }}</code>
                    </flux:table.cell>
                    <flux:table.cell>{{ $role->users_count }}</flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">{{ $role->description ?? '—' }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-2 justify-end">
                            @if(auth()->user()->hasPermission('role.assign_permission'))
                                <flux:button size="sm" variant="ghost" icon="key"
                                    wire:click="managePermissions({{ $role->id }})" />
                            @endif
                            @if(auth()->user()->hasPermission('role.edit'))
                                <flux:button size="sm" variant="ghost" icon="pencil"
                                    wire:click="edit({{ $role->id }})" />
                            @endif
                            @if(auth()->user()->hasPermission('role.delete'))
                                <flux:button size="sm" variant="ghost" icon="trash"
                                    class="text-red-500 hover:text-red-700"
                                    wire:click="confirmDelete({{ $role->id }})" />
                            @endif
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="py-12 text-center text-zinc-400">Belum ada role.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    {{-- Create / Edit Modal --}}
    <flux:modal wire:model="showModal" class="max-w-md">
        <div class="p-1">
            <flux:heading class="mb-1">{{ $editingId ? 'Edit Role' : 'Tambah Role' }}</flux:heading>
            <div class="mt-4 space-y-4">
                <flux:input wire:model="name" label="Slug Role"
                    placeholder="contoh: staff_it"
                    description="Huruf kecil, angka, dan underscore saja." />
                <flux:input wire:model="displayName" label="Nama Tampilan" placeholder="contoh: Staff IT" />
                <flux:textarea wire:model="description" label="Deskripsi" rows="3" />
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showModal', false)">Batal</flux:button>
                <flux:button variant="primary" wire:click="save" wire:loading.attr="disabled">Simpan</flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Permission Modal --}}
    <flux:modal wire:model="showPermModal" class="w-full max-w-2xl">
        <div class="p-1">
            <flux:heading class="mb-1">Kelola Permission</flux:heading>
            <flux:subheading class="mb-4">Pilih permission yang dimiliki role ini.</flux:subheading>
            <div class="max-h-96 overflow-y-auto space-y-4 pr-1">
                @foreach($this->permissions as $module => $perms)
                    <div>
                        <div class="mb-2 text-xs font-semibold uppercase tracking-wider text-zinc-500">{{ $module }}</div>
                        <div class="grid gap-2 sm:grid-cols-2">
                            @foreach($perms as $perm)
                                <flux:checkbox wire:model="selectedPermissions"
                                    value="{{ $perm->id }}" :label="$perm->display_name" />
                            @endforeach
                        </div>
                    </div>
                    <flux:separator />
                @endforeach
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showPermModal', false)">Batal</flux:button>
                <flux:button variant="primary" wire:click="savePermissions" wire:loading.attr="disabled">
                    Simpan Permission
                </flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Delete Confirm --}}
    <flux:modal wire:model="showDelete" class="max-w-sm">
        <div class="p-1">
            <flux:heading class="mb-2">Hapus Role?</flux:heading>
            <flux:text class="mb-6">Role yang masih digunakan pengguna tidak dapat dihapus.</flux:text>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showDelete', false)">Batal</flux:button>
                <flux:button variant="danger" wire:click="delete">Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>

