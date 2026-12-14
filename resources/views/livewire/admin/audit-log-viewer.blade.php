<div>
    <x-page-header title="Audit Log" description="Riwayat seluruh aktivitas sistem. Log bersifat permanen dan tidak dapat diubah." />

    <div class="mb-4 flex flex-wrap gap-3">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari pengguna…" icon="magnifying-glass" clearable class="max-w-xs" />
        <flux:select wire:model.live="module" class="w-40">
            <flux:select.option value="">Semua Modul</flux:select.option>
            @foreach($this->availableModules as $mod)
                <flux:select.option value="{{ $mod }}">{{ $mod }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="action" class="w-40">
            <flux:select.option value="">Semua Aksi</flux:select.option>
            @foreach($this->availableActions as $act)
                <flux:select.option value="{{ $act }}">{{ $act }}</flux:select.option>
            @endforeach
        </flux:select>
        <div class="flex items-center gap-2">
            <flux:input wire:model.live="dateFrom" type="date" class="w-36" />
            <span class="text-[#94a3b8] text-sm">—</span>
            <flux:input wire:model.live="dateTo" type="date" class="w-36" />
        </div>
    </div>

    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f6f8fb]">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Waktu</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Pengguna</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Modul</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">Aksi</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f6f8fb]">
                @forelse($this->logs as $log)
                    <tr class="hover:bg-[#f6f8fb] transition-colors" wire:key="{{ $log->id }}">
                        <td class="px-4 py-3 text-xs text-[#66758a] whitespace-nowrap">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-[#243447]">{{ $log->user?->name ?? 'System' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-[#eaf3f9] px-2.5 py-0.5 text-[11px] font-medium text-[#1d5f91]">{{ $log->module }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <code class="rounded-md bg-[#f6f8fb] border border-[#e5eaf0] px-2 py-0.5 text-xs font-mono text-[#243447]">{{ $log->action }}</code>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#94a3b8]">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-16 text-center">
                        <flux:icon name="clipboard-document-list" class="size-10 text-[#e5eaf0] mx-auto mb-2" />
                        <p class="text-sm text-[#94a3b8]">Belum ada log aktivitas.</p>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $this->logs->links() }}</div>
</div>
