<div>
    <x-page-header title="Manajemen Divisi" description="Kelola struktur organisasi dan hierarki divisi.">
        @if(auth()->user()->hasPermission('division.create'))
            <flux:button icon="plus" variant="primary" wire:click="create" size="sm">Tambah Divisi</flux:button>
        @endif
    </x-page-header>

    <div class="mb-4">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari nama atau kode divisi…" icon="magnifying-glass" clearable class="max-w-xs" />
    </div>

    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f6f8fb]">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Divisi</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Kode</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Induk</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Anggota</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Status</th>
                    <th class="px-4 py-3 bg-[#f6f8fb]"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f6f8fb]">
                @forelse($this->divisions as $division)
                    <tr class="hover:bg-[#f6f8fb] transition-colors" wire:key="{{ $division->id }}">
                        <td class="px-4 py-3">
                            <p class="font-medium text-[#243447]">{{ $division->name }}</p>
                            @if($division->description)
                                <p class="text-xs text-[#66758a] mt-0.5">{{ Str::limit($division->description, 50) }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <code class="rounded-md bg-[#f6f8fb] border border-[#e5eaf0] px-2 py-0.5 text-xs font-mono text-[#2878a8]">{{ $division->code }}</code>
                        </td>
                        <td class="px-4 py-3 text-sm text-[#66758a]">{{ $division->parent?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-semibold text-zinc-600">{{ $division->users_count }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if($division->is_active)
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 border border-emerald-200">
                                    <span class="size-1.5 rounded-full bg-emerald-500"></span>Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-zinc-100 px-2.5 py-0.5 text-[11px] font-medium text-zinc-500 border border-zinc-200">
                                    <span class="size-1.5 rounded-full bg-zinc-400"></span>Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                @if(auth()->user()->hasPermission('division.edit'))
                                    <button wire:click="edit({{ $division->id }})" class="rounded-lg p-1.5 text-[#66758a] hover:bg-[#eaf3f9] hover:text-[#2878a8] transition-colors"><flux:icon name="pencil" class="size-4" /></button>
                                    <button wire:click="toggleActive({{ $division->id }})" class="rounded-lg p-1.5 text-[#66758a] hover:bg-[#f6f8fb] transition-colors"><flux:icon :name="$division->is_active ? 'eye-slash' : 'eye'" class="size-4" /></button>
                                @endif
                                @if(auth()->user()->hasPermission('division.delete'))
                                    <button wire:click="confirmDelete({{ $division->id }})" class="rounded-lg p-1.5 text-[#66758a] hover:bg-red-50 hover:text-red-600 transition-colors"><flux:icon name="trash" class="size-4" /></button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-16 text-center">
                        <flux:icon name="building-office-2" class="size-10 text-[#e5eaf0] mx-auto mb-2" />
                        <p class="text-sm text-[#94a3b8]">Belum ada divisi.</p>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $this->divisions->links() }}</div>

    {{-- Create/Edit Modal --}}
    <flux:modal wire:model="showModal" class="max-w-lg">
        <div class="p-1">
            <h3 class="text-base font-semibold text-[#243447] mb-5">{{ $editingId ? 'Edit Divisi' : 'Tambah Divisi' }}</h3>
            <div class="space-y-4">
                <flux:input wire:model="name" label="Nama Divisi" required />
                <flux:input wire:model="code" label="Kode Divisi" placeholder="Contoh: IT, HR, FIN" description="Huruf kapital dan angka, unik." required />
                <flux:textarea wire:model="description" label="Deskripsi" rows="2" />
                <flux:select wire:model="parentId" label="Divisi Induk">
                    <flux:select.option value="">— Tidak ada —</flux:select.option>
                    @foreach($this->parentDivisions as $parent)
                        <flux:select.option value="{{ $parent->id }}">{{ $parent->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:checkbox wire:model="isActive" label="Divisi Aktif" />
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showModal', false)">Batal</flux:button>
                <flux:button variant="primary" wire:click="save">Simpan</flux:button>
            </div>
        </div>
    </flux:modal>

    <flux:modal wire:model="showDelete" class="max-w-sm">
        <div class="p-1">
            <h3 class="text-sm font-semibold text-[#243447] mb-2">Hapus Divisi?</h3>
            <p class="text-sm text-[#66758a] mb-5">Divisi yang masih memiliki anggota tidak dapat dihapus.</p>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showDelete', false)">Batal</flux:button>
                <flux:button variant="danger" wire:click="delete">Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
