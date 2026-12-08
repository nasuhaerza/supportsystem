<div>
    <div class="mb-6">
        <flux:heading size="xl">Lowongan</flux:heading>
        <flux:subheading>Kelola lowongan rekrutmen dari pengajuan yang disetujui.</flux:subheading>
    </div>

    {{-- Filters --}}
    <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <flux:input wire:model.live.debounce.300ms="search"
            placeholder="Cari nomor, judul, posisi…" icon="magnifying-glass" clearable />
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
        <flux:select wire:model.live="categoryFilter">
            <flux:select.option value="">Semua Kategori</flux:select.option>
            <flux:select.option value="dosen">Dosen</flux:select.option>
            <flux:select.option value="staff">Staff</flux:select.option>
            <flux:select.option value="other">Lainnya</flux:select.option>
        </flux:select>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>No. Lowongan</flux:table.column>
            <flux:table.column>Judul / Posisi</flux:table.column>
            <flux:table.column>Divisi</flux:table.column>
            <flux:table.column>Qty</flux:table.column>
            <flux:table.column>Pelamar</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse($this->vacancies as $vacancy)
                @php
                    $statusColor = match($vacancy->status->badgeColor()) {
                        'green' => 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
                        'blue'  => 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300',
                        'red'   => 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
                        default => 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-300',
                    };
                @endphp
                <flux:table.row :key="$vacancy->id">
                    <flux:table.cell class="font-mono text-xs">
                        <flux:link :href="route('vacancies.show', $vacancy)" wire:navigate>
                            {{ $vacancy->vacancy_number }}
                        </flux:link>
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="font-medium text-sm">{{ $vacancy->title }}</div>
                        <div class="text-xs text-zinc-500">{{ $vacancy->position_name ?? '—' }}</div>
                    </flux:table.cell>
                    <flux:table.cell class="text-sm">{{ $vacancy->division?->name ?? '—' }}</flux:table.cell>
                    <flux:table.cell class="text-sm">{{ $vacancy->quantity }}</flux:table.cell>
                    <flux:table.cell class="text-sm">{{ $vacancy->applications_count }}</flux:table.cell>
                    <flux:table.cell>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusColor }}">
                            {{ $vacancy->status->label() }}
                        </span>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="xs" variant="ghost" icon="eye"
                            :href="route('vacancies.show', $vacancy)" wire:navigate />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7" class="py-12 text-center text-zinc-400">
                        <flux:icon name="briefcase" class="mx-auto mb-2 size-10 opacity-40" />
                        <div>Belum ada lowongan. Buat dari pengajuan yang telah disetujui.</div>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">{{ $this->vacancies->links() }}</div>
</div>
