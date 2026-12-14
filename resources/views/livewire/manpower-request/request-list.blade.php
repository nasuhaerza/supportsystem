<div>
    <x-page-header title="Pengajuan Kebutuhan SDM" description="Kelola dan pantau pengajuan kebutuhan tenaga kerja.">
        @can('create', \App\Models\ManpowerRequest::class)
            <flux:button icon="plus" variant="primary" :href="route('requests.create')" wire:navigate size="sm">
                Buat Pengajuan
            </flux:button>
        @endcan
    </x-page-header>

    {{-- Filters --}}
    <div class="mb-4 flex flex-wrap gap-3">
        <flux:input wire:model.live.debounce.300ms="search"
            placeholder="Cari nomor, posisi, atau judul…" icon="magnifying-glass" clearable class="max-w-xs" />
        <flux:select wire:model.live="statusFilter" class="w-44">
            <flux:select.option value="">Semua Status</flux:select.option>
            @foreach($this->statuses as $s)
                <flux:select.option value="{{ $s['value'] }}">{{ $s['label'] }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="divisionFilter" class="w-44">
            <flux:select.option value="">Semua Divisi</flux:select.option>
            @foreach($this->divisions as $d)
                <flux:select.option value="{{ $d->id }}">{{ $d->name }}</flux:select.option>
            @endforeach
        </flux:select>
        <div class="flex items-center gap-2">
            <flux:input wire:model.live="dateFrom" type="date" class="w-36" />
            <span class="text-[#94a3b8] text-sm">—</span>
            <flux:input wire:model.live="dateTo" type="date" class="w-36" />
        </div>
    </div>

    {{-- Table --}}
    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f6f8fb]">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb] cursor-pointer hover:text-[#243447]"
                        wire:click="sortBy('request_number')">
                        No. Pengajuan
                        @if($sortField === 'request_number')<flux:icon :name="$sortDirection === 'asc' ? 'chevron-up' : 'chevron-down'" class="inline size-3 ml-1" />@endif
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb] cursor-pointer hover:text-[#243447]"
                        wire:click="sortBy('position_name')">
                        Posisi / Judul
                        @if($sortField === 'position_name')<flux:icon :name="$sortDirection === 'asc' ? 'chevron-up' : 'chevron-down'" class="inline size-3 ml-1" />@endif
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Divisi</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Pemohon</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Qty</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb] cursor-pointer"
                        wire:click="sortBy('status')">
                        Status
                        @if($sortField === 'status')<flux:icon :name="$sortDirection === 'asc' ? 'chevron-up' : 'chevron-down'" class="inline size-3 ml-1" />@endif
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb] cursor-pointer"
                        wire:click="sortBy('created_at')">
                        Tanggal
                        @if($sortField === 'created_at')<flux:icon :name="$sortDirection === 'asc' ? 'chevron-up' : 'chevron-down'" class="inline size-3 ml-1" />@endif
                    </th>
                    <th class="px-4 py-3 bg-[#f6f8fb]"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f6f8fb]">
                @forelse($this->requests as $request)
                    <tr class="hover:bg-[#f6f8fb] transition-colors" wire:key="{{ $request->id }}">
                        <td class="px-4 py-3">
                            <a href="{{ route('requests.show', $request) }}" wire:navigate
                               class="font-mono text-xs font-semibold text-[#2878a8] hover:text-[#1d5f91]">
                                {{ $request->request_number }}
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-[#243447] text-sm">{{ $request->position_name }}</p>
                            <p class="text-xs text-[#66758a] truncate max-w-[180px]">{{ $request->title }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm text-[#243447]">{{ $request->division?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-[#66758a]">{{ $request->requester?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-center text-sm font-semibold text-[#243447]">{{ $request->quantity }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$request->status" /></td>
                        <td class="px-4 py-3 text-xs text-[#66758a] whitespace-nowrap">{{ $request->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('requests.show', $request) }}" wire:navigate
                               class="rounded-lg p-1.5 text-[#66758a] hover:bg-[#eaf3f9] hover:text-[#2878a8] transition-colors inline-flex">
                                <flux:icon name="eye" class="size-4" />
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-16 text-center">
                            <flux:icon name="document-text" class="size-10 text-[#e5eaf0] mx-auto mb-3" />
                            <p class="text-sm text-[#94a3b8]">Tidak ada pengajuan ditemukan.</p>
                            @can('create', \App\Models\ManpowerRequest::class)
                                <a href="{{ route('requests.create') }}" wire:navigate
                                   class="mt-2 inline-block text-xs font-medium text-[#2878a8]">Buat pengajuan pertama →</a>
                            @endcan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $this->requests->links() }}</div>
</div>
