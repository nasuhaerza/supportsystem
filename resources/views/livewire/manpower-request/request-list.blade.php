<div>
    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl">Pengajuan Kebutuhan SDM</flux:heading>
            <flux:subheading>Kelola dan pantau pengajuan kebutuhan tenaga kerja.</flux:subheading>
        </div>
        @can('create', \App\Models\ManpowerRequest::class)
            <flux:button icon="plus" variant="primary" :href="route('requests.create')" wire:navigate>
                Buat Pengajuan
            </flux:button>
        @endcan
    </div>

    {{-- Filters --}}
    <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <flux:input wire:model.live.debounce.300ms="search"
            placeholder="Cari nomor, posisi, atau judul…" icon="magnifying-glass" clearable />
        <flux:select wire:model.live="statusFilter">
            <flux:select.option value="">Semua Status</flux:select.option>
            @foreach($this->statuses as $s)
                <flux:select.option value="{{ $s['value'] }}">{{ $s['label'] }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="divisionFilter">
            <flux:select.option value="">Semua Divisi</flux:select.option>
            @foreach($this->divisions as $d)
                <flux:select.option value="{{ $d->id }}">{{ $d->name }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:input wire:model.live="dateFrom" type="date" label="" placeholder="Dari" />
        <flux:input wire:model.live="dateTo" type="date" placeholder="Sampai" />
    </div>

    {{-- Table --}}
    <flux:table>
        <flux:table.columns>
            <flux:table.column wire:click="sortBy('request_number')" class="cursor-pointer">
                No. Pengajuan @if($sortField === 'request_number') <flux:icon :name="$sortDirection === 'asc' ? 'chevron-up' : 'chevron-down'" class="inline size-3" /> @endif
            </flux:table.column>
            <flux:table.column wire:click="sortBy('position_name')" class="cursor-pointer">
                Posisi @if($sortField === 'position_name') <flux:icon :name="$sortDirection === 'asc' ? 'chevron-up' : 'chevron-down'" class="inline size-3" /> @endif
            </flux:table.column>
            <flux:table.column>Divisi</flux:table.column>
            <flux:table.column>Pemohon</flux:table.column>
            <flux:table.column>Qty</flux:table.column>
            <flux:table.column wire:click="sortBy('status')" class="cursor-pointer">
                Status @if($sortField === 'status') <flux:icon :name="$sortDirection === 'asc' ? 'chevron-up' : 'chevron-down'" class="inline size-3" /> @endif
            </flux:table.column>
            <flux:table.column>Tanggal</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse($this->requests as $request)
                <flux:table.row :key="$request->id">
                    <flux:table.cell class="font-mono text-xs">
                        <flux:link :href="route('requests.show', $request)" wire:navigate>
                            {{ $request->request_number }}
                        </flux:link>
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="font-medium text-sm">{{ $request->position_name }}</div>
                        <div class="text-xs text-zinc-500">{{ $request->title }}</div>
                    </flux:table.cell>
                    <flux:table.cell class="text-sm">{{ $request->division?->name }}</flux:table.cell>
                    <flux:table.cell class="text-sm">{{ $request->requester?->name }}</flux:table.cell>
                    <flux:table.cell class="text-sm">{{ $request->quantity }}</flux:table.cell>
                    <flux:table.cell>
                        <x-status-badge :status="$request->status" />
                    </flux:table.cell>
                    <flux:table.cell class="text-xs text-zinc-500">
                        {{ $request->created_at->format('d M Y') }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="xs" variant="ghost" icon="eye"
                            :href="route('requests.show', $request)" wire:navigate />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="8" class="py-12 text-center text-zinc-400">
                        <flux:icon name="document-text" class="mx-auto mb-2 size-10 opacity-40" />
                        <div>Tidak ada pengajuan ditemukan.</div>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">{{ $this->requests->links() }}</div>
</div>
