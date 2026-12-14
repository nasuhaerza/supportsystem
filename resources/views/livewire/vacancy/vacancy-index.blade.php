<div>
    <x-page-header title="Lowongan" description="Kelola lowongan rekrutmen yang dibuat dari pengajuan disetujui.">
        {{-- No create button here — created from request detail --}}
    </x-page-header>

    <div class="mb-4 flex flex-wrap gap-3">
        <flux:input wire:model.live.debounce.300ms="search"
            placeholder="Cari nomor, judul, posisi…" icon="magnifying-glass" clearable class="max-w-xs" />
        <flux:select wire:model.live="statusFilter" class="w-40">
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
        <flux:select wire:model.live="categoryFilter" class="w-36">
            <flux:select.option value="">Semua Kategori</flux:select.option>
            <flux:select.option value="dosen">Dosen</flux:select.option>
            <flux:select.option value="staff">Staff</flux:select.option>
            <flux:select.option value="other">Lainnya</flux:select.option>
        </flux:select>
    </div>

    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[#f6f8fb]">
                    @foreach(['No. Lowongan', 'Judul / Posisi', 'Divisi', 'Qty', 'Pelamar', 'Status', 'Dibuka', ''] as $h)
                        <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f6f8fb]">
                @forelse($this->vacancies as $vacancy)
                    <tr class="hover:bg-[#f6f8fb] transition-colors" wire:key="{{ $vacancy->id }}">
                        <td class="px-4 py-3">
                            <a href="{{ route('vacancies.show', $vacancy) }}" wire:navigate
                               class="font-mono text-xs font-semibold text-[#2878a8] hover:text-[#1d5f91]">
                                {{ $vacancy->vacancy_number }}
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-[#243447] text-sm">{{ $vacancy->title }}</p>
                            <p class="text-xs text-[#66758a]">{{ $vacancy->position_name ?? '—' }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm text-[#243447]">{{ $vacancy->division?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm font-semibold text-center text-[#243447]">{{ $vacancy->quantity }}</td>
                        <td class="px-4 py-3 text-sm text-center text-[#243447]">
                            <span class="rounded-full bg-[#eaf3f9] px-2 py-0.5 text-xs font-semibold text-[#1d5f91]">
                                {{ $vacancy->applications_count }}
                            </span>
                        </td>
                        <td class="px-4 py-3"><x-status-badge :status="$vacancy->status" /></td>
                        <td class="px-4 py-3 text-xs text-[#66758a]">{{ $vacancy->open_date?->format('d M Y') ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('vacancies.show', $vacancy) }}" wire:navigate
                               class="rounded-lg p-1.5 text-[#66758a] hover:bg-[#eaf3f9] hover:text-[#2878a8] transition-colors inline-flex">
                                <flux:icon name="eye" class="size-4" />
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-16 text-center">
                            <flux:icon name="briefcase" class="size-10 text-[#e5eaf0] mx-auto mb-3" />
                            <p class="text-sm text-[#94a3b8]">Belum ada lowongan. Buat dari pengajuan yang telah disetujui.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $this->vacancies->links() }}</div>
</div>
