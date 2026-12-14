<div>
    <x-page-header title="Kandidat" description="Kelola data kandidat dan lamaran rekrutmen.">
        <flux:button icon="plus" variant="primary" :href="route('candidates.create')" wire:navigate size="sm">
            Tambah Kandidat
        </flux:button>
    </x-page-header>

    <div class="mb-4 flex flex-wrap gap-3">
        <flux:input wire:model.live.debounce.300ms="search"
            placeholder="Cari nama, email, atau telepon…" icon="magnifying-glass" clearable class="max-w-xs" />
        <flux:select wire:model.live="statusFilter" class="w-44">
            <flux:select.option value="">Semua Status</flux:select.option>
            @foreach($this->statuses as $s)
                <flux:select.option value="{{ $s['value'] }}">{{ $s['label'] }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="educationFilter" class="w-36">
            <flux:select.option value="">Semua Pendidikan</flux:select.option>
            @foreach($this->educationLevels as $l)
                <flux:select.option value="{{ $l['value'] }}">{{ $l['label'] }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="vacancyFilter" class="w-52">
            <flux:select.option value="">Semua Lowongan</flux:select.option>
            @foreach($this->vacancies as $v)
                <flux:select.option value="{{ $v->id }}">{{ $v->vacancy_number }} — {{ Str::limit($v->title, 22) }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f6f8fb]">
                    @foreach(['Kandidat', 'Pendidikan', 'Pengalaman', 'Lamaran', 'Terdaftar', ''] as $h)
                        <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f6f8fb]">
                @forelse($this->candidates as $candidate)
                    <tr class="hover:bg-[#f6f8fb] transition-colors" wire:key="{{ $candidate->id }}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">
                                    {{ Str::upper(Str::substr($candidate->full_name, 0, 1)) }}
                                </div>
                                <div>
                                    <a href="{{ route('candidates.show', $candidate) }}" wire:navigate
                                       class="text-sm font-medium text-[#243447] hover:text-[#2878a8]">
                                        {{ $candidate->full_name }}
                                    </a>
                                    <p class="text-xs text-[#66758a]">{{ $candidate->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-[#243447]">{{ $candidate->last_education?->label() ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-[#243447]">
                            {{ $candidate->years_of_experience !== null ? $candidate->years_of_experience.' thn' : '—' }}
                        </td>
                        <td class="px-4 py-3">
                            @foreach($candidate->applications->take(2) as $app)
                                <span class="block text-xs text-[#66758a] truncate max-w-[140px]">{{ $app->vacancy?->vacancy_number }}</span>
                            @endforeach
                            @if($candidate->applications_count > 2)
                                <span class="text-xs text-[#94a3b8]">+{{ $candidate->applications_count - 2 }} lainnya</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-[#66758a]">{{ $candidate->registered_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('candidates.show', $candidate) }}" wire:navigate
                               class="rounded-lg p-1.5 text-[#66758a] hover:bg-[#eaf3f9] hover:text-[#2878a8] transition-colors inline-flex">
                                <flux:icon name="eye" class="size-4" />
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-16 text-center">
                            <flux:icon name="user-group" class="size-10 text-[#e5eaf0] mx-auto mb-3" />
                            <p class="text-sm text-[#94a3b8]">Tidak ada kandidat ditemukan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $this->candidates->links() }}</div>
</div>
