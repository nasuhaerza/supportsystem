<div>
    <x-page-header title="Manajemen Pengguna" description="Kelola akun, role, dan divisi seluruh pengguna sistem.">
        @if(auth()->user()->hasPermission('user.create'))
            <flux:button icon="plus" variant="primary" wire:click="create" size="sm">Tambah Pengguna</flux:button>
        @endif
    </x-page-header>

    {{-- Filters --}}
    <div class="mb-4 flex flex-wrap gap-3">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama atau email…" icon="magnifying-glass" clearable class="max-w-xs" />
        <flux:select wire:model.live="roleFilter" class="w-40">
            <flux:select.option value="">Semua Role</flux:select.option>
            @foreach($this->roles as $role)
                <flux:select.option value="{{ $role->id }}">{{ $role->display_name }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="divisionFilter" class="w-44">
            <flux:select.option value="">Semua Divisi</flux:select.option>
            @foreach($this->divisions as $division)
                <flux:select.option value="{{ $division->id }}">{{ $division->name }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="statusFilter" class="w-36">
            <flux:select.option value="">Semua Status</flux:select.option>
            <flux:select.option value="1">Aktif</flux:select.option>
            <flux:select.option value="0">Nonaktif</flux:select.option>
        </flux:select>
    </div>

    {{-- Table --}}
    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f6f8fb]">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Pengguna</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Role</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Divisi</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Bergabung</th>
                    <th class="px-4 py-3 bg-[#f6f8fb]"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f6f8fb]">
                @forelse($this->users as $user)
                    <tr class="hover:bg-[#f6f8fb] transition-colors" wire:key="{{ $user->id }}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-[#123b68] text-white text-xs font-semibold">
                                    {{ $user->initials() }}
                                </div>
                                <div>
                                    <p class="font-medium text-[#243447] text-sm">{{ $user->name }}</p>
                                    <p class="text-xs text-[#66758a]">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @forelse($user->roles as $role)
                                <span class="inline-flex items-center rounded-full bg-[#eaf3f9] px-2.5 py-0.5 text-[11px] font-medium text-[#1d5f91]">
                                    {{ $role->display_name }}
                                </span>
                            @empty
                                <span class="text-xs text-[#94a3b8]">Belum ada role</span>
                            @endforelse
                        </td>
                        <td class="px-4 py-3 text-sm text-[#243447]">{{ $user->division?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if($user->is_active)
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 border border-emerald-200">
                                    <span class="size-1.5 rounded-full bg-emerald-500"></span> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-zinc-100 px-2.5 py-0.5 text-[11px] font-medium text-zinc-500 border border-zinc-200">
                                    <span class="size-1.5 rounded-full bg-zinc-400"></span> Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-[#66758a]">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                @if(auth()->user()->hasPermission('user.edit'))
                                    <button wire:click="edit({{ $user->id }})"
                                        class="rounded-lg p-1.5 text-[#66758a] hover:bg-[#eaf3f9] hover:text-[#2878a8] transition-colors" title="Edit">
                                        <flux:icon name="pencil" class="size-4" />
                                    </button>
                                @endif
                                @if(auth()->user()->hasPermission('user.activate') && $user->id !== auth()->id())
                                    <button wire:click="toggleActive({{ $user->id }})"
                                        class="rounded-lg p-1.5 text-[#66758a] hover:bg-[#f6f8fb] transition-colors" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <flux:icon :name="$user->is_active ? 'eye-slash' : 'eye'" class="size-4" />
                                    </button>
                                @endif
                                @if(auth()->user()->hasPermission('user.delete') && $user->id !== auth()->id())
                                    <button wire:click="confirmDelete({{ $user->id }})"
                                        class="rounded-lg p-1.5 text-[#66758a] hover:bg-red-50 hover:text-red-600 transition-colors" title="Hapus">
                                        <flux:icon name="trash" class="size-4" />
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-16 text-center">
                            <flux:icon name="users" class="size-10 text-[#e5eaf0] mx-auto mb-3" />
                            <p class="text-sm text-[#94a3b8]">Tidak ada pengguna ditemukan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $this->users->links() }}</div>

    {{-- Create / Edit Modal --}}
    <flux:modal wire:model="showModal" class="w-full max-w-lg">
        <div class="p-1">
            <h3 class="text-base font-semibold text-[#243447] mb-1">{{ $editingId ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h3>
            <p class="text-sm text-[#66758a] mb-5">{{ $editingId ? 'Perbarui data akun pengguna.' : 'Role ditetapkan administrator, bukan pengguna sendiri.' }}</p>
            <div class="space-y-4">
                <flux:input wire:model="name" label="Nama Lengkap" required />
                <flux:input wire:model="email" type="email" label="Email" required />
                <flux:input wire:model="password" type="password" :label="$editingId ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password'" :required="!$editingId" placeholder="Minimal 8 karakter" />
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

    {{-- Delete Modal --}}
    <flux:modal wire:model="showDelete" class="max-w-sm">
        <div class="p-1">
            <div class="flex items-center gap-3 mb-4">
                <div class="flex size-10 items-center justify-center rounded-full bg-red-100">
                    <flux:icon name="trash" class="size-5 text-red-600" />
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#243447]">Hapus Pengguna?</h3>
                    <p class="text-xs text-[#66758a]">Akun akan di-soft-delete dan tidak dapat diakses.</p>
                </div>
            </div>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showDelete', false)">Batal</flux:button>
                <flux:button variant="danger" wire:click="delete">Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
