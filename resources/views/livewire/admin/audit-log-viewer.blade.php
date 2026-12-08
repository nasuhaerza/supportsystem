<div>
    <div class="mb-6">
        <flux:heading size="xl">Audit Log</flux:heading>
        <flux:subheading>Riwayat seluruh aktivitas penting dalam sistem. Log bersifat permanen dan tidak dapat diubah.</flux:subheading>
    </div>

    <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <flux:input wire:model.live.debounce.300ms="search"
            placeholder="Cari pengguna…" icon="magnifying-glass" clearable />
        <flux:select wire:model.live="module">
            <flux:select.option value="">Semua Modul</flux:select.option>
            @foreach($this->availableModules as $mod)
                <flux:select.option value="{{ $mod }}">{{ $mod }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="action">
            <flux:select.option value="">Semua Aksi</flux:select.option>
            @foreach($this->availableActions as $act)
                <flux:select.option value="{{ $act }}">{{ $act }}</flux:select.option>
            @endforeach
        </flux:select>
        <div class="flex gap-2">
            <flux:input wire:model.live="dateFrom" type="date" />
            <flux:input wire:model.live="dateTo"   type="date" />
        </div>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Waktu</flux:table.column>
            <flux:table.column>Pengguna</flux:table.column>
            <flux:table.column>Modul</flux:table.column>
            <flux:table.column>Aksi</flux:table.column>
            <flux:table.column>IP</flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse($this->logs as $log)
                <flux:table.row :key="$log->id">
                    <flux:table.cell class="text-xs text-zinc-500 whitespace-nowrap">
                        {{ $log->created_at->format('d M Y H:i:s') }}
                    </flux:table.cell>
                    <flux:table.cell class="text-sm">
                        {{ $log->user?->name ?? 'System' }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge size="sm" variant="pill">{{ $log->module }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>
                        <code class="text-xs rounded bg-zinc-100 px-1.5 py-0.5 dark:bg-zinc-700">
                            {{ $log->action }}
                        </code>
                    </flux:table.cell>
                    <flux:table.cell class="text-xs text-zinc-400">
                        {{ $log->ip_address ?? '—' }}
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="py-12 text-center text-zinc-400">
                        Belum ada log aktivitas.
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">{{ $this->logs->links() }}</div>
</div>

