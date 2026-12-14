<div>
    <x-page-header title="Role & Permission" description="Kelola hak akses setiap role dalam sistem.">
        @if(auth()->user()->hasPermission('role.create'))
            <flux:button icon="plus" variant="primary" wire:click="create" size="sm">Tambah Role</flux:button>
        @endif
    </x-page-header>

    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f6f8fb]">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Role</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Slug</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Pengguna</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Deskripsi</th>
                    <th class="px-4 py-3 bg-[#f6f8fb]"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f6f8fb]">
                @forelse($this->roles as $role)
                    <tr class="hover:bg-[#f6f8fb] transition-colors" wire:key="{{ $role->id }}">
                        <td class="px-4 py-3 font-semibold text-[#243447]">{{ $role->display_name }}</td>
                        <td class="px-4 py-3">
                            <code class="rounded-md bg-[#f6f8fb] border border-[#e5eaf0] px-2 py-0.5 text-xs font-mono text-[#2878a8]">{{ $role->name }}</code>
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-semibold text-zinc-600">{{ $role->users_count }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-[#66758a]">{{ $role->description ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                @if(auth()->user()->hasPermission('role.assign_permission'))
                                    <button wire:click="managePermissions({{ $role->id }})"
                                        class="rounded-lg p-1.5 text-[#66758a] hover:bg-[#eaf3f9] hover:text-[#2878a8] transition-colors" title="Kelola Permission">
                                        <flux:icon name="key" class="size-4" />
                                    </button>
                                @endif
                                @if(auth()->user()->hasPermission('role.edit'))
                                    <button wire:click="edit({{ $role->id }})"
                                        class="rounded-lg p-1.5 text-[#66758a] hover:bg-[#eaf3f9] hover:text-[#2878a8] transition-colors" title="Edit">
                                        <flux:icon name="pencil" class="size-4" />
                                    </button>
                                @endif
                                @if(auth()->user()->hasPermission('role.delete'))
                                    <button wire:click="confirmDelete({{ $role->id }})"
                                        class="rounded-lg p-1.5 text-[#66758a] hover:bg-red-50 hover:text-red-600 transition-colors" title="Hapus">
                                        <flux:icon name="trash" class="size-4" />
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-16 text-center text-sm text-[#94a3b8]">Belum ada role.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Create/Edit Modal --}}
    <flux:modal wire:model="showModal" class="max-w-md">
        <div class="p-1">
            <h3 class="text-base font-semibold text-[#243447] mb-5">{{ $editingId ? 'Edit Role' : 'Tambah Role' }}</h3>
            <div class="space-y-4">
                <flux:input wire:model="name" label="Slug Role" placeholder="Contoh: staff_it" description="Huruf kecil, angka, underscore saja." />
                <flux:input wire:model="displayName" label="Nama Tampilan" placeholder="Contoh: Staff IT" />
                <flux:textarea wire:model="description" label="Deskripsi" rows="2" />
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showModal', false)">Batal</flux:button>
                <flux:button variant="primary" wire:click="save">Simpan</flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Permission Modal --}}
    <flux:modal wire:model="showPermModal" class="w-full max-w-2xl">
        <div class="p-1">
            <h3 class="text-base font-semibold text-[#243447] mb-1">Kelola Permission</h3>
            <p class="text-sm text-[#66758a] mb-5">Pilih permission yang dimiliki role ini. Dikelompokkan per modul.</p>
            <div class="max-h-96 overflow-y-auto space-y-5 pr-1">
                @foreach($this->permissions as $module => $perms)
                    <div>
                        <h4 class="mb-2 text-xs font-bold uppercase tracking-widest text-[#66758a] flex items-center gap-2">
                            <span class="flex-1 h-px bg-[#e5eaf0]"></span>
                            {{ $module }}
                            <span class="flex-1 h-px bg-[#e5eaf0]"></span>
                        </h4>
                        <div class="grid gap-2 sm:grid-cols-2">
                            @foreach($perms as $perm)
                                <label class="flex items-center gap-2.5 rounded-lg border border-[#e5eaf0] bg-[#f6f8fb] px-3 py-2 cursor-pointer hover:border-[#a9cde9] hover:bg-[#eaf3f9] transition-colors">
                                    <input type="checkbox" wire:model="selectedPermissions" value="{{ $perm->id }}"
                                        class="size-4 rounded border-[#d4d4d4] text-[#2878a8] focus:ring-[#2878a8]" />
                                    <span class="text-xs text-[#243447] font-medium">{{ $perm->display_name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showPermModal', false)">Batal</flux:button>
                <flux:button variant="primary" wire:click="savePermissions">Simpan Permission</flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Delete Modal --}}
    <flux:modal wire:model="showDelete" class="max-w-sm">
        <div class="p-1">
            <h3 class="text-sm font-semibold text-[#243447] mb-2">Hapus Role?</h3>
            <p class="text-sm text-[#66758a] mb-5">Role yang masih digunakan pengguna tidak dapat dihapus.</p>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showDelete', false)">Batal</flux:button>
                <flux:button variant="danger" wire:click="delete">Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
