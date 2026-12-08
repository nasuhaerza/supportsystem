<div class="space-y-6">
    <div>
        <flux:heading size="xl">Dashboard SDM</flux:heading>
        <flux:subheading>Selamat datang, {{ auth()->user()->name }}.</flux:subheading>
    </div>

    {{-- ── Request Stats ────────────────────────────────────────────────── --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['icon' => 'clock',   'value' => $this->stats['pending_sdm'],    'label' => 'Menunggu Review SDM',  'color' => 'yellow'],
            ['icon' => 'clipboard-document-check', 'value' => $this->stats['reviewed'], 'label' => 'Sudah Diperiksa', 'color' => 'blue'],
            ['icon' => 'arrow-path', 'value' => $this->stats['needs_revision'], 'label' => 'Perlu Revisi', 'color' => 'orange'],
            ['icon' => 'check-circle', 'value' => $this->stats['fully_approved'], 'label' => 'Disetujui', 'color' => 'green'],
        ] as $s)
            <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:icon :name="$s['icon']" class="size-5 mb-2 text-{{ $s['color'] }}-500" />
                <div class="text-2xl font-bold">{{ $s['value'] }}</div>
                <div class="text-xs text-zinc-500">{{ $s['label'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- ── Vacancy Stats ─────────────────────────────────────────────────── --}}
    <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="mb-4 flex items-center justify-between">
            <flux:heading size="lg">Rekrutmen</flux:heading>
            <flux:link :href="route('vacancies.index')" wire:navigate class="text-sm">Kelola Lowongan →</flux:link>
        </div>
        <div class="grid gap-4 grid-cols-3 sm:grid-cols-6">
            <div class="text-center">
                <div class="text-2xl font-bold">{{ $this->stats['total_vacancies'] }}</div>
                <div class="text-xs text-zinc-500">Total Lowongan</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ $this->stats['active_vacancies'] }}</div>
                <div class="text-xs text-zinc-500">Aktif</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $this->stats['closed_vacancies'] }}</div>
                <div class="text-xs text-zinc-500">Ditutup</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold">{{ $this->stats['total_candidates'] }}</div>
                <div class="text-xs text-zinc-500">Kandidat</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-orange-600">{{ $this->stats['doc_review'] + $this->stats['incomplete_docs'] }}</div>
                <div class="text-xs text-zinc-500">Review Dokumen</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-indigo-600">{{ $this->stats['interview'] }}</div>
                <div class="text-xs text-zinc-500">Interview</div>
            </div>
        </div>
    </div>

    {{-- ── Candidate Status Summary ──────────────────────────────────────── --}}
    <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="mb-4 flex items-center justify-between">
            <flux:heading size="lg">Status Kandidat</flux:heading>
            <flux:link :href="route('candidates.index')" wire:navigate class="text-sm">Kelola Kandidat →</flux:link>
        </div>
        <div class="grid gap-4 grid-cols-2 sm:grid-cols-5">
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $this->stats['admin_eligible'] }}</div>
                <div class="text-xs text-zinc-500">Eligible Adm.</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-indigo-600">{{ $this->stats['interview'] }}</div>
                <div class="text-xs text-zinc-500">Interview</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ $this->stats['accepted'] }}</div>
                <div class="text-xs text-zinc-500">Diterima</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-red-600">{{ $this->stats['rejected'] }}</div>
                <div class="text-xs text-zinc-500">Ditolak</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-orange-600">{{ $this->stats['incomplete_docs'] }}</div>
                <div class="text-xs text-zinc-500">Dok. Kurang</div>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- ── Pending approval queue ──────────────────────────────────────── --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="mb-4 flex items-center justify-between">
                <flux:heading size="lg">Pengajuan Menunggu Anda</flux:heading>
                <flux:link :href="route('approvals.index')" wire:navigate class="text-sm">Approval Inbox →</flux:link>
            </div>
            <div class="space-y-3">
                @forelse($this->pendingRequests as $request)
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <flux:link :href="route('approvals.show', $request)" wire:navigate class="text-sm font-medium">
                                {{ $request->request_number }} — {{ $request->position_name }}
                            </flux:link>
                            <div class="text-xs text-zinc-500">
                                {{ $request->division?->name }} · {{ $request->quantity }} orang
                            </div>
                        </div>
                        <flux:button size="xs" variant="primary" :href="route('approvals.show', $request)" wire:navigate>
                            Tinjau
                        </flux:button>
                    </div>
                @empty
                    <div class="text-sm text-zinc-400 py-4 text-center">Tidak ada pengajuan menunggu.</div>
                @endforelse
            </div>
        </div>

        {{-- ── Recent vacancies ───────────────────────────────────────────── --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg" class="mb-4">Lowongan Terbaru</flux:heading>
            <div class="space-y-3">
                @forelse($this->recentVacancies as $vacancy)
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <flux:link :href="route('vacancies.show', $vacancy)" wire:navigate class="text-sm font-medium">
                                {{ $vacancy->vacancy_number }} — {{ Str::limit($vacancy->title, 30) }}
                            </flux:link>
                            <div class="text-xs text-zinc-500">
                                {{ $vacancy->division?->name }} · {{ $vacancy->applications_count }} pelamar
                            </div>
                        </div>
                        <span class="text-xs text-zinc-400">{{ $vacancy->status->label() }}</span>
                    </div>
                @empty
                    <div class="text-sm text-zinc-400 py-4 text-center">Belum ada lowongan.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── Recent candidates ──────────────────────────────────────────────── --}}
    <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:heading size="lg" class="mb-4">Kandidat Terbaru</flux:heading>
        <div class="space-y-3">
            @forelse($this->recentCandidates as $candidate)
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0 flex items-center gap-3">
                        <flux:avatar :name="$candidate->full_name" size="sm" />
                        <div>
                            <flux:link :href="route('candidates.show', $candidate)" wire:navigate class="text-sm font-medium">
                                {{ $candidate->full_name }}
                            </flux:link>
                            <div class="text-xs text-zinc-500">
                                {{ $candidate->last_education?->label() ?? '—' }} · {{ $candidate->applications_count }} lamaran
                            </div>
                        </div>
                    </div>
                    <span class="text-xs text-zinc-400">{{ $candidate->registered_at->diffForHumans() }}</span>
                </div>
            @empty
                <div class="text-sm text-zinc-400 py-4 text-center">Belum ada kandidat.</div>
                <div class="text-center">
                    <flux:button size="sm" variant="primary" icon="plus" :href="route('candidates.create')" wire:navigate>
                        Tambah Kandidat
                    </flux:button>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ── Coming soon: SPK module ────────────────────────────────────────── --}}
    <div class="rounded-xl border border-dashed border-zinc-300 bg-zinc-50 p-6 text-center dark:border-zinc-600 dark:bg-zinc-800/50">
        <flux:icon name="chart-bar" class="mx-auto mb-2 size-8 text-zinc-300 dark:text-zinc-600" />
        <div class="font-medium text-sm">Modul Seleksi AHP-TOPSIS</div>
        <flux:badge size="sm" variant="pill" class="mt-2">Segera — Increment 4</flux:badge>
    </div>
</div>
