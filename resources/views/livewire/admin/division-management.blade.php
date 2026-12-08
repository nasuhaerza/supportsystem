<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl">Manajemen Divisi</flux:heading>
            <flux:subheading>Kelola struktur divisi organisasi.</flux:subheading>
        </div>
        @if(auth()->user()->hasPermission('division.create'))
            <flux:button icon="plus" variant="primary" wire:click="create">Tambah Divisi</flux:button>
        @endif
    </div>

    <div class="mb-4">
        <flux:input wire:model.live.debounce.300ms="search"
            placeholder="Cari nama atau kode divisi…"
            icon="magnifying-glass" clearable class="max-w-sm" />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Divisi</flux:table.column>
            <flux:table.column>Kode</flux:table.column>
            <flux:table.column>Induk</flux:table.column>
            <flux:table.column>Anggota</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse($this->divisions as $division)
                <flux:table.row :key="$division->id">
                    <flux:table.cell>
                        <div class="font-medium">{{ $division->name }}</div>
                        @if($division->description)
                            <div class="text-xs text-zinc-500">{{ Str::limit($division->description, 60) }}</div>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>
                        <code class="rounded bg-zinc-100 px-1.5 py-0.5 text-xs dark:bg-zinc-700">
                            {{ $division->code }}
                        </code>
                    </flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">
                        {{ $division->parent?->name ?? '—' }}
                    </flux:table.cell>
                    <flux:table.cell>{{ $division->users_count }}</flux:table.cell>
                    <flux:table.cell>
                        @if($division->is_active)
                            <flux:badge color="green" size="sm">Aktif</flux:badge>
                        @else
                            <flux:badge color="zinc" size="sm">Nonaktif</flux:badge>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-2 justify-end">
                            @if(auth()->user()->hasPermission('division.edit'))
                                <flux:button size="sm" variant="ghost" icon="pencil"
                                    wire:click="edit({{ $division->id }})" />
                                <flux:button size="sm" variant="ghost"
                                    :icon="$division->is_active ? 'eye-slash' : 'eye'"
                                    wire:click="toggleActive({{ $division->id }})" />
                            @endif
                            @if(auth()->user()->hasPermission('division.delete'))
                                <flux:button size="sm" variant="ghost" icon="trash"
                                    class="text-red-500 hover:text-red-700"
                                    wire:click="confirmDelete({{ $division->id }})" />
                            @endif
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6" class="py-12 text-center text-zinc-400">
                        <flux:icon name="building-office" class="mx-auto mb-2 size-10 opacity-40" />
                        <div>Belum ada divisi.</div>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">{{ $this->divisions->links() }}</div>

    {{-- Create / Edit Modal --}}
    <flux:modal wire:model="showModal" class="max-w-lg">
        <div class="p-1">
            <flux:heading class="mb-1">{{ $editingId ? 'Edit Divisi' : 'Tambah Divisi' }}</flux:heading>
            <div class="mt-4 space-y-4">
                <flux:input wire:model="name" label="Nama Divisi"
                    placeholder="Nama lengkap divisi" required />
                <flux:input wire:model="code" label="Kode Divisi"
                    placeholder="Contoh: IT, HR, FIN"
                    description="Huruf dan angka saja, unik per divisi." required />
                <flux:textarea wire:model="description" label="Deskripsi" rows="3"
                    placeholder="Deskripsi singkat divisi." />
                <flux:select wire:model="parentId" label="Divisi Induk">
                    <flux:select.option value="">— Tidak ada (divisi utama) —</flux:select.option>
                    @foreach($this->parentDivisions as $parent)
                        <flux:select.option value="{{ $parent->id }}">{{ $parent->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:checkbox wire:model="isActive" label="Divisi Aktif" />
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

    {{-- Delete Confirm --}}
    <flux:modal wire:model="showDelete" class="max-w-sm">
        <div class="p-1">
            <flux:heading class="mb-2">Hapus Divisi?</flux:heading>
            <flux:text class="mb-6">
                Divisi yang masih memiliki anggota tidak dapat dihapus.
            </flux:text>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showDelete', false)">Batal</flux:button>
                <flux:button variant="danger" wire:click="delete">Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>

