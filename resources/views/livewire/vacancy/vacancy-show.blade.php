<div>
    <x-page-header
        :title="$vacancy->title"
        :breadcrumbs="[
            ['label' => 'Lowongan', 'href' => route('vacancies.index')],
            ['label' => $vacancy->vacancy_number],
        ]"
    >
        <div class="flex flex-wrap gap-2">
            @can('update', $vacancy)
                <flux:button icon="pencil" size="sm" :href="route('vacancies.edit', $vacancy)" wire:navigate>Edit</flux:button>
            @endcan
            @can('publish', $vacancy)
                <flux:button icon="rocket-launch" variant="primary" size="sm" wire:click="publish" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="publish">Publikasikan</span>
                    <span wire:loading wire:target="publish">Memproses…</span>
                </flux:button>
            @endcan
            @can('close', $vacancy)
                <flux:button icon="lock-closed" size="sm" wire:click="confirmClose">Tutup Lowongan</flux:button>
            @endcan
            @can('cancel', $vacancy)
                <flux:button icon="x-mark" variant="danger" size="sm" wire:click="confirmCancel">Batalkan</flux:button>
            @endcan
        </div>
    </x-page-header>

    <div class="mb-5 flex flex-wrap items-center gap-3">
        <x-status-badge :status="$vacancy->status" size="md" />
        <span class="text-sm text-[#66758a]">
            {{ $vacancy->vacancy_number }} ·
            Pengajuan: <a href="{{ route('requests.show', $vacancy->manpowerRequest) }}" wire:navigate
                class="text-[#2878a8] hover:text-[#1d5f91] font-medium">{{ $vacancy->manpowerRequest->request_number }}</a>
            · Dibuat {{ $vacancy->created_at->format('d M Y') }} oleh {{ $vacancy->creator?->name }}
        </span>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Main --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                <h3 class="text-sm font-semibold text-[#243447] mb-4">Informasi Lowongan</h3>
                <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2 text-sm">
                    @foreach([
                        ['Posisi', $vacancy->position_name ?? '—'],
                        ['Kategori', $vacancy->job_category?->label() ?? '—'],
                        ['Jenis Kerja', $vacancy->employment_type?->label() ?? '—'],
                        ['Jumlah Kebutuhan', $vacancy->quantity.' orang'],
                        ['Divisi', $vacancy->division?->name ?? '—'],
                        ['Lokasi', $vacancy->work_location ?? '—'],
                        ['Pendidikan Min.', $vacancy->required_education_level?->label() ?? '—'],
                        ['Pengalaman Min.', $vacancy->required_experience_years !== null ? $vacancy->required_experience_years.' tahun' : '—'],
                        ['Tanggal Buka', $vacancy->open_date?->format('d M Y') ?? '—'],
                        ['Tanggal Tutup', $vacancy->close_date?->format('d M Y') ?? '—'],
                    ] as [$label, $value])
                        <div>
                            <dt class="text-xs text-[#94a3b8] font-medium">{{ $label }}</dt>
                            <dd class="mt-0.5 font-medium text-[#243447]">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
                @foreach([['description', 'Deskripsi Pekerjaan'], ['required_skills', 'Keahlian yang Dibutuhkan'], ['notes', 'Catatan']] as [$field, $label])
                    @if($vacancy->$field)
                        <div class="mt-4 pt-4 border-t border-[#f6f8fb]">
                            <p class="text-xs text-[#94a3b8] font-medium mb-1">{{ $label }}</p>
                            <p class="text-sm text-[#243447] leading-relaxed whitespace-pre-line">{{ $vacancy->$field }}</p>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Applicants list --}}
            <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-[#243447]">
                        Pelamar
                        <span class="ml-1.5 rounded-full bg-[#eaf3f9] px-2.5 py-0.5 text-xs font-bold text-[#1d5f91]">{{ $this->applications->total() }}</span>
                    </h3>
                    <a href="{{ route('candidates.create') }}" wire:navigate class="text-xs font-medium text-[#2878a8] hover:text-[#1d5f91]">
                        + Tambah Kandidat
                    </a>
                </div>

                @forelse($this->applications as $application)
                    <div class="flex items-center justify-between gap-3 py-2.5 border-b border-[#f6f8fb] last:border-0">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-semibold">
                                {{ Str::upper(Str::substr($application->candidate->full_name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <a href="{{ route('candidates.show', $application->candidate) }}" wire:navigate
                                   class="text-sm font-medium text-[#243447] hover:text-[#2878a8] truncate block">
                                    {{ $application->candidate->full_name }}
                                </a>
                                <p class="text-xs text-[#66758a]">{{ $application->candidate->email }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <x-status-badge :status="$application->status" />
                            <span class="text-xs text-[#94a3b8]">{{ $application->applied_at->format('d M Y') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <flux:icon name="user-group" class="size-8 text-[#e5eaf0] mx-auto mb-2" />
                        <p class="text-sm text-[#94a3b8]">Belum ada pelamar.</p>
                    </div>
                @endforelse
                <div class="mt-3">{{ $this->applications->links() }}</div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-5">
            {{-- Status distribution --}}
            <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                <h3 class="text-sm font-semibold text-[#243447] mb-3">Distribusi Status</h3>
                @forelse($this->statusCounts as $item)
                    <div class="flex items-center justify-between py-1.5 border-b border-[#f6f8fb] last:border-0">
                        <span class="text-xs text-[#66758a]">{{ $item['label'] }}</span>
                        <span class="rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-bold text-zinc-600">{{ $item['count'] }}</span>
                    </div>
                @empty
                    <p class="text-xs text-[#94a3b8]">Belum ada pelamar.</p>
                @endforelse
            </div>

            {{-- Status history --}}
            <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                <h3 class="text-sm font-semibold text-[#243447] mb-3">Riwayat Status</h3>
                <div class="space-y-3">
                    @forelse($vacancy->statusHistories as $history)
                        <div class="text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-[#243447]">{{ $history->to_status }}</span>
                                <span class="text-[#94a3b8]">{{ $history->changed_at->format('d M Y, H:i') }}</span>
                            </div>
                            @if($history->reason)
                                <p class="text-[#66758a] mt-0.5">{{ $history->reason }}</p>
                            @endif
                            <p class="text-[#94a3b8]">oleh {{ $history->changer?->name }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-[#94a3b8]">—</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Close / Cancel Modals --}}
    <flux:modal wire:model="showCloseModal" class="max-w-sm">
        <div class="p-1">
            <h3 class="text-sm font-semibold text-[#243447] mb-2">Tutup Lowongan?</h3>
            <p class="text-sm text-[#66758a] mb-4">Lowongan tidak akan menerima pendaftar baru.</p>
            <flux:textarea wire:model="statusReason" label="Catatan (opsional)" rows="2" class="mb-4" />
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showCloseModal', false)">Batal</flux:button>
                <flux:button variant="primary" wire:click="close">Tutup</flux:button>
            </div>
        </div>
    </flux:modal>
    <flux:modal wire:model="showCancelModal" class="max-w-sm">
        <div class="p-1">
            <h3 class="text-sm font-semibold text-[#243447] mb-2">Batalkan Lowongan?</h3>
            <flux:textarea wire:model="statusReason" label="Alasan Pembatalan (wajib)" rows="2" class="mb-4" />
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showCancelModal', false)">Batal</flux:button>
                <flux:button variant="danger" wire:click="cancel">Ya, Batalkan</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
