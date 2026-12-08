<div>
    <div class="mb-4 text-sm text-zinc-500">
        <flux:link :href="route('vacancies.index')" wire:navigate>Lowongan</flux:link>
        <span class="mx-1">/</span>
        <span class="text-zinc-900 dark:text-zinc-100">{{ $vacancy->vacancy_number }}</span>
    </div>

    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <flux:heading size="xl">{{ $vacancy->title }}</flux:heading>
                @php
                    $statusColor = match($vacancy->status->badgeColor()) {
                        'green' => 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
                        'blue'  => 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300',
                        'red'   => 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
                        default => 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-300',
                    };
                @endphp
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusColor }}">
                    {{ $vacancy->status->label() }}
                </span>
            </div>
            <flux:subheading>
                {{ $vacancy->vacancy_number }} ·
                Pengajuan: <flux:link :href="route('requests.show', $vacancy->manpowerRequest)" wire:navigate>{{ $vacancy->manpowerRequest->request_number }}</flux:link>
                · Dibuat {{ $vacancy->created_at->format('d M Y') }}
            </flux:subheading>
        </div>

        <div class="flex flex-wrap gap-2">
            @can('update', $vacancy)
                <flux:button icon="pencil" :href="route('vacancies.edit', $vacancy)" wire:navigate>Edit</flux:button>
            @endcan
            @can('publish', $vacancy)
                <flux:button icon="rocket-launch" variant="primary" wire:click="publish" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="publish">Publikasikan</span>
                    <span wire:loading wire:target="publish">Memproses…</span>
                </flux:button>
            @endcan
            @can('close', $vacancy)
                <flux:button icon="lock-closed" variant="subtle" wire:click="confirmClose">Tutup</flux:button>
            @endcan
            @can('cancel', $vacancy)
                <flux:button icon="x-mark" variant="danger" wire:click="confirmCancel">Batalkan</flux:button>
            @endcan
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-5">
            {{-- Vacancy info --}}
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="md" class="mb-4">Informasi Lowongan</flux:heading>
                <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2 text-sm">
                    <div><dt class="text-zinc-500">Posisi</dt><dd class="font-medium">{{ $vacancy->position_name ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Kategori</dt><dd class="font-medium">{{ $vacancy->job_category?->label() ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Jenis Kerja</dt><dd class="font-medium">{{ $vacancy->employment_type?->label() ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Jumlah</dt><dd class="font-medium">{{ $vacancy->quantity }} orang</dd></div>
                    <div><dt class="text-zinc-500">Divisi</dt><dd class="font-medium">{{ $vacancy->division?->name ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Lokasi</dt><dd class="font-medium">{{ $vacancy->work_location ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Pendidikan Min.</dt><dd class="font-medium">{{ $vacancy->required_education_level?->label() ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Pengalaman Min.</dt><dd class="font-medium">{{ $vacancy->required_experience_years !== null ? $vacancy->required_experience_years.' tahun' : '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Dibuka</dt><dd class="font-medium">{{ $vacancy->open_date?->format('d M Y') ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Ditutup</dt><dd class="font-medium">{{ $vacancy->close_date?->format('d M Y') ?? '—' }}</dd></div>
                </dl>

                @if($vacancy->description)
                    <div class="mt-4"><dt class="text-zinc-500 text-sm">Deskripsi</dt>
                        <p class="mt-1 text-sm whitespace-pre-line">{{ $vacancy->description }}</p></div>
                @endif
                @if($vacancy->required_skills)
                    <div class="mt-4"><dt class="text-zinc-500 text-sm">Keahlian</dt>
                        <p class="mt-1 text-sm whitespace-pre-line">{{ $vacancy->required_skills }}</p></div>
                @endif
                @if($vacancy->notes)
                    <div class="mt-4"><dt class="text-zinc-500 text-sm">Catatan</dt>
                        <p class="mt-1 text-sm whitespace-pre-line">{{ $vacancy->notes }}</p></div>
                @endif
            </div>

            {{-- Applicants --}}
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="mb-4 flex items-center justify-between">
                    <flux:heading size="md">Pelamar ({{ $this->applications->total() }})</flux:heading>
                </div>

                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Kandidat</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                        <flux:table.column>Melamar</flux:table.column>
                        <flux:table.column></flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @forelse($this->applications as $application)
                            <flux:table.row :key="$application->id">
                                <flux:table.cell>
                                    <flux:link :href="route('candidates.show', $application->candidate)" wire:navigate class="text-sm font-medium">
                                        {{ $application->candidate->full_name }}
                                    </flux:link>
                                    <div class="text-xs text-zinc-500">{{ $application->candidate->email }}</div>
                                </flux:table.cell>
                                <flux:table.cell>
                                    <span class="inline-flex items-center rounded-full bg-zinc-100 dark:bg-zinc-700 px-2.5 py-0.5 text-xs font-medium">
                                        {{ $application->status->label() }}
                                    </span>
                                </flux:table.cell>
                                <flux:table.cell class="text-xs text-zinc-500">
                                    {{ $application->applied_at->format('d M Y') }}
                                </flux:table.cell>
                                <flux:table.cell>
                                    <flux:button size="xs" variant="ghost" icon="eye"
                                        :href="route('candidates.show', $application->candidate)" wire:navigate />
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="4" class="py-8 text-center text-zinc-400 text-sm">
                                    Belum ada pelamar.
                                </flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>

                <div class="mt-3">{{ $this->applications->links() }}</div>
            </div>
        </div>

        {{-- Sidebar: status history + counts --}}
        <div class="space-y-5">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="md" class="mb-4">Status Pelamar</flux:heading>
                <div class="space-y-2">
                    @forelse($this->statusCounts as $item)
                        <div class="flex items-center justify-between text-sm">
                            <span>{{ $item['label'] }}</span>
                            <flux:badge size="sm" variant="pill">{{ $item['count'] }}</flux:badge>
                        </div>
                    @empty
                        <div class="text-sm text-zinc-400">Belum ada pelamar.</div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="md" class="mb-4">Riwayat Status Lowongan</flux:heading>
                <div class="space-y-3">
                    @forelse($vacancy->statusHistories as $history)
                        <div class="text-sm">
                            <span class="font-medium">{{ $history->to_status }}</span>
                            <span class="text-zinc-400"> — {{ $history->changer?->name }}</span>
                            @if($history->reason)
                                <div class="text-xs text-zinc-500 mt-0.5">{{ $history->reason }}</div>
                            @endif
                            <div class="text-xs text-zinc-400">{{ $history->changed_at->format('d M Y, H:i') }}</div>
                        </div>
                    @empty
                        <div class="text-sm text-zinc-400">—</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Close modal --}}
    <flux:modal wire:model="showCloseModal" class="max-w-sm">
        <div class="p-1">
            <flux:heading class="mb-2">Tutup Lowongan?</flux:heading>
            <flux:text class="mb-4">Lowongan tidak akan menerima pendaftar baru.</flux:text>
            <flux:textarea wire:model="statusReason" label="Catatan (opsional)" rows="2" class="mb-4" />
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showCloseModal', false)">Batal</flux:button>
                <flux:button variant="primary" wire:click="close">Tutup Lowongan</flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Cancel modal --}}
    <flux:modal wire:model="showCancelModal" class="max-w-sm">
        <div class="p-1">
            <flux:heading class="mb-2">Batalkan Lowongan?</flux:heading>
            <flux:text class="mb-4">Pembatalan memerlukan alasan dan tidak dapat dibatalkan.</flux:text>
            <flux:textarea wire:model="statusReason" label="Alasan (wajib)" rows="2" class="mb-4" />
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showCancelModal', false)">Batal</flux:button>
                <flux:button variant="danger" wire:click="cancel">Ya, Batalkan</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
