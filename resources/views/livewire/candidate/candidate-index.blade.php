<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl">Kandidat</flux:heading>
            <flux:subheading>Kelola data kandidat dan lamaran.</flux:subheading>
        </div>
        <flux:button icon="plus" variant="primary" :href="route('candidates.create')" wire:navigate>
            Tambah Kandidat
        </flux:button>
    </div>

    <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <flux:input wire:model.live.debounce.300ms="search"
            placeholder="Cari nama, email, telepon…" icon="magnifying-glass" clearable />
        <flux:select wire:model.live="statusFilter">
            <flux:select.option value="">Semua Status</flux:select.option>
            @foreach($this->statuses as $s)
                <flux:select.option value="{{ $s['value'] }}">{{ $s['label'] }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="educationFilter">
            <flux:select.option value="">Semua Pendidikan</flux:select.option>
            @foreach($this->educationLevels as $l)
                <flux:select.option value="{{ $l['value'] }}">{{ $l['label'] }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="vacancyFilter">
            <flux:select.option value="">Semua Lowongan</flux:select.option>
            @foreach($this->vacancies as $v)
                <flux:select.option value="{{ $v->id }}">{{ $v->vacancy_number }} — {{ Str::limit($v->title, 25) }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Kandidat</flux:table.column>
            <flux:table.column>Pendidikan</flux:table.column>
            <flux:table.column>Pengalaman</flux:table.column>
            <flux:table.column>Lamaran</flux:table.column>
            <flux:table.column>Terdaftar</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse($this->candidates as $candidate)
                <flux:table.row :key="$candidate->id">
                    <flux:table.cell>
                        <div class="flex items-center gap-3">
                            <flux:avatar :name="$candidate->full_name" size="sm" />
                            <div>
                                <flux:link :href="route('candidates.show', $candidate)" wire:navigate class="text-sm font-medium">
                                    {{ $candidate->full_name }}
                                </flux:link>
                                <div class="text-xs text-zinc-500">{{ $candidate->email }}</div>
                            </div>
                        </div>
                    </flux:table.cell>
                    <flux:table.cell class="text-sm">
                        {{ $candidate->last_education?->label() ?? '—' }}
                    </flux:table.cell>
                    <flux:table.cell class="text-sm">
                        {{ $candidate->years_of_experience !== null ? $candidate->years_of_experience.' thn' : '—' }}
                    </flux:table.cell>
                    <flux:table.cell class="text-sm">
                        @foreach($candidate->applications->take(2) as $app)
                            <div class="text-xs">{{ $app->vacancy?->vacancy_number }}</div>
                        @endforeach
                        @if($candidate->applications_count > 2)
                            <div class="text-xs text-zinc-400">+{{ $candidate->applications_count - 2 }} lainnya</div>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell class="text-xs text-zinc-500">
                        {{ $candidate->registered_at->format('d M Y') }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="xs" variant="ghost" icon="eye"
                            :href="route('candidates.show', $candidate)" wire:navigate />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6" class="py-12 text-center text-zinc-400">
                        <flux:icon name="user-group" class="mx-auto mb-2 size-10 opacity-40" />
                        <div>Tidak ada kandidat ditemukan.</div>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">{{ $this->candidates->links() }}</div>
</div>
