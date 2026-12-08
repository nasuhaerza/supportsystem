<div>
    {{-- ── Page Header ──────────────────────────────────────────────────── --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl">Manajemen Pengguna</flux:heading>
            <flux:subheading>Kelola akun, role, dan divisi seluruh pengguna sistem.</flux:subheading>
        </div>
        @if(auth()->user()->hasPermission('user.create'))
            <flux:button icon="plus" variant="primary" wire:click="create">
                Tambah Pengguna
            </flux:button>
        @endif
    </div>

    {{-- ── Filters ──────────────────────────────────────────────────────── --}}
    <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <flux:input wire:model.live.debounce.300ms="search"
            placeholder="Cari nama atau email…" icon="magnifying-glass" clearable />
        <flux:select wire:model.live="roleFilter">
            <flux:select.option value="">Semua Role</flux:select.option>
            @foreach($this->roles as $role)
                <flux:select.option value="{{ $role->id }}">{{ $role->display_name }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="divisionFilter">
            <flux:select.option value="">Semua Divisi</flux:select.option>
            @foreach($this->divisions as $division)
                <flux:select.option value="{{ $division->id }}">{{ $division->name }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="statusFilter">
            <flux:select.option value="">Semua Status</flux:select.option>
            <flux:select.option value="1">Aktif</flux:select.option>
            <flux:select.option value="0">Nonaktif</flux:select.option>
        </flux:select>
    </div>

    {{-- ── Table ────────────────────────────────────────────────────────── --}}
    <flux:table>
        <flux:table.columns>
            <flux:table.column>Pengguna</flux:table.column>
            <flux:table.column>Role</flux:table.column>
            <flux:table.column>Divisi</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column>Bergabung</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse($this->users as $user)
                <flux:table.row :key="$user->id">
                    <flux:table.cell>
                        <div class="flex items-center gap-3">
                            <flux:avatar :name="$user->name" :initials="$user->initials()" size="sm" />
                            <div>
                                <div class="font-medium text-sm">{{ $user->name }}</div>
                                <div class="text-xs text-zinc-500">{{ $user->email }}</div>
                            </div>
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        @forelse($user->roles as $role)
                            <flux:badge size="sm" variant="pill">{{ $role->display_name }}</flux:badge>
                        @empty
                            <flux:badge size="sm" variant="pill" color="zinc">Belum ada role</flux:badge>
                        @endforelse
                    </flux:table.cell>
                    <flux:table.cell>{{ $user->division?->name ?? '—' }}</flux:table.cell>
                    <flux:table.cell>
                        @if($user->is_active)
                            <flux:badge color="green" size="sm">Aktif</flux:badge>
                        @else
                            <flux:badge color="red" size="sm">Nonaktif</flux:badge>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">
                        {{ $user->created_at->format('d M Y') }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-2 justify-end">
                            @if(auth()->user()->hasPermission('user.edit'))
                                <flux:button size="sm" variant="ghost" icon="pencil"
                                    wire:click="edit({{ $user->id }})" />
                            @endif
                            @if(auth()->user()->hasPermission('user.activate') && $user->id !== auth()->id())
                                <flux:button size="sm" variant="ghost"
                                    :icon="$user->is_active ? 'eye-slash' : 'eye'"
                                    wire:click="toggleActive({{ $user->id }})" />
                            @endif
                            @if(auth()->user()->hasPermission('user.delete') && $user->id !== auth()->id())
                                <flux:button size="sm" variant="ghost" icon="trash"
                                    class="text-red-500 hover:text-red-700"
                                    wire:click="confirmDelete({{ $user->id }})" />
                            @endif
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6" class="py-12 text-center text-zinc-400">
                        <flux:icon name="users" class="mx-auto mb-2 size-10 opacity-40" />
                        <div>Tidak ada pengguna ditemukan.</div>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">{{ $this->users->links() }}</div>

    {{-- ── Create / Edit Modal ──────────────────────────────────────────── --}}
    <flux:modal wire:model="showModal" class="w-full max-w-lg">
        <div class="p-1">
            <flux:heading class="mb-1">{{ $editingId ? 'Edit Pengguna' : 'Tambah Pengguna' }}</flux:heading>
            <flux:subheading class="mb-5">
                {{ $editingId ? 'Perbarui data akun pengguna.' : 'Buat akun baru. Role akan ditetapkan oleh administrator.' }}
            </flux:subheading>

            <div class="space-y-4">
                <flux:input wire:model="name" label="Nama Lengkap"
                    placeholder="Nama lengkap pengguna" required />
                <flux:input wire:model="email" label="Email"
                    type="email" placeholder="email@domain.com" required />
                <flux:input wire:model="password"
                    label="{{ $editingId ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password' }}"
                    type="password" :required="!$editingId" placeholder="Minimal 8 karakter" />
                <flux:select wire:model="roleId" label="Role">
                    <flux:select.option value="">— Pilih Role —</flux:select.option>
                    @foreach($this->roles as $role)
                        <flux:select.option value="{{ $role->id }}">{{ $role->display_name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:select wire:model="divisionId" label="Divisi">
                    <flux:select.option value="">— Tidak ada —</flux:select.option>
                    @foreach($this->divisions as $division)
                        <flux:select.option value="{{ $division->id }}">{{ $division->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:checkbox wire:model="isActive" label="Akun Aktif" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showModal', false)">Batal</flux:button>
                <flux:button variant="primary" wire:click="save" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="save">Simpan</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- ── Delete Confirm Modal ─────────────────────────────────────────── --}}
    <flux:modal wire:model="showDelete" class="max-w-sm">
        <div class="p-1">
            <flux:heading class="mb-2">Hapus Pengguna?</flux:heading>
            <flux:text class="mb-6">Akun akan dihapus (soft delete). Tindakan ini tidak dapat dibatalkan melalui UI.</flux:text>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showDelete', false)">Batal</flux:button>
                <flux:button variant="danger" wire:click="delete">Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>

