<div>
    <x-page-header title="Dashboard SDM" description="Kelola pengajuan, lowongan, dan kandidat rekrutmen." />

    {{-- ── Request + Vacancy + Candidate Stats Row ────────────────── --}}
    <div class="grid gap-4 grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 mb-6">
        <x-stat-card icon="clock"       :value="$this->stats['pending_sdm']"    label="Menunggu SDM"    color="amber"  :href="route('approvals.index')" />
        <x-stat-card icon="check-circle" :value="$this->stats['fully_approved']" label="Disetujui"       color="green"  />
        <x-stat-card icon="briefcase"   :value="$this->stats['active_vacancies']" label="Lowongan Aktif" color="blue"   :href="route('vacancies.index')" />
        <x-stat-card icon="user-group"  :value="$this->stats['total_candidates']" label="Total Kandidat" color="indigo" :href="route('candidates.index')" />
        <x-stat-card icon="document-magnifying-glass" :value="$this->stats['doc_review'] + $this->stats['incomplete_docs']" label="Review Dokumen" color="orange" />
        <x-stat-card icon="chat-bubble-left-right" :value="$this->stats['interview']" label="Interview" color="purple" />
    </div>

    {{-- ── Candidate Funnel ─────────────────────────────────────────── --}}
    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-[#243447]">Funnel Kandidat</h3>
            <a href="{{ route('candidates.index') }}" wire:navigate class="text-xs font-medium text-[#2878a8]">Kelola Kandidat →</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            @foreach([
                ['label' => 'Eligible Adm.', 'value' => $this->stats['admin_eligible'], 'color' => 'text-[#2878a8]'],
                ['label' => 'Interview',      'value' => $this->stats['interview'],      'color' => 'text-indigo-600'],
                ['label' => 'Final Review',   'value' => 0,                              'color' => 'text-[#66758a]'],
                ['label' => 'Diterima',       'value' => $this->stats['accepted'],       'color' => 'text-emerald-600'],
                ['label' => 'Ditolak',        'value' => $this->stats['rejected'],       'color' => 'text-red-600'],
            ] as $item)
                <div class="text-center">
                    <div class="text-2xl font-bold {{ $item['color'] }}">{{ $item['value'] }}</div>
                    <div class="text-xs text-[#66758a] mt-0.5">{{ $item['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Pending Requests --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-[#243447]">Pengajuan Menunggu</h3>
                <a href="{{ route('approvals.index') }}" wire:navigate class="text-xs font-medium text-[#2878a8]">Inbox →</a>
            </div>
            <div class="space-y-2">
                @forelse($this->pendingRequests as $request)
                    <a href="{{ route('approvals.show', $request) }}" wire:navigate
                       class="flex items-center justify-between gap-3 rounded-lg px-3 py-2 hover:bg-[#f6f8fb] transition-colors">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-[#243447] truncate">{{ $request->position_name }}</p>
                            <p class="text-xs text-[#66758a] truncate">{{ $request->division?->name }} · {{ $request->quantity }} orang</p>
                        </div>
                        <flux:icon name="chevron-right" class="size-4 text-[#94a3b8] shrink-0" />
                    </a>
                @empty
                    <div class="flex flex-col items-center py-6 text-center">
                        <flux:icon name="check-circle" class="size-8 text-[#e5eaf0] mb-2" />
                        <p class="text-xs text-[#94a3b8]">Semua sudah diproses.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Vacancies --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-[#243447]">Lowongan Terbaru</h3>
                <a href="{{ route('vacancies.index') }}" wire:navigate class="text-xs font-medium text-[#2878a8]">Semua →</a>
            </div>
            <div class="space-y-2">
                @forelse($this->recentVacancies as $vacancy)
                    <a href="{{ route('vacancies.show', $vacancy) }}" wire:navigate
                       class="flex items-center justify-between gap-3 rounded-lg px-3 py-2 hover:bg-[#f6f8fb] transition-colors">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-[#243447] truncate">{{ Str::limit($vacancy->title, 28) }}</p>
                            <p class="text-xs text-[#66758a]">{{ $vacancy->applications_count }} pelamar</p>
                        </div>
                        <x-status-badge :status="$vacancy->status" />
                    </a>
                @empty
                    <div class="flex flex-col items-center py-6 text-center">
                        <flux:icon name="briefcase" class="size-8 text-[#e5eaf0] mb-2" />
                        <p class="text-xs text-[#94a3b8]">Belum ada lowongan.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Candidates --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-[#243447]">Kandidat Terbaru</h3>
                <a href="{{ route('candidates.index') }}" wire:navigate class="text-xs font-medium text-[#2878a8]">Semua →</a>
            </div>
            <div class="space-y-2">
                @forelse($this->recentCandidates as $candidate)
                    <a href="{{ route('candidates.show', $candidate) }}" wire:navigate
                       class="flex items-center gap-3 rounded-lg px-3 py-2 hover:bg-[#f6f8fb] transition-colors">
                        <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-semibold">
                            {{ Str::upper(Str::substr($candidate->full_name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-[#243447] truncate">{{ $candidate->full_name }}</p>
                            <p class="text-xs text-[#66758a] truncate">{{ $candidate->last_education?->label() ?? '—' }} · {{ $candidate->applications_count }} lamaran</p>
                        </div>
                    </a>
                @empty
                    <div class="flex flex-col items-center py-6 text-center">
                        <flux:icon name="user-group" class="size-8 text-[#e5eaf0] mb-2" />
                        <p class="text-xs text-[#94a3b8]">Belum ada kandidat.</p>
                        <a href="{{ route('candidates.create') }}" wire:navigate class="mt-2 text-xs font-medium text-[#2878a8]">Tambah →</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Coming soon --}}
    <div class="mt-6 rounded-xl border border-dashed border-[#a9cde9] bg-[#eaf3f9]/50 p-5 text-center">
        <flux:icon name="chart-bar" class="size-8 text-[#a9cde9] mx-auto mb-2" />
        <p class="text-sm font-medium text-[#1d5f91]">Modul Seleksi AHP-TOPSIS</p>
        <p class="text-xs text-[#66758a] mt-0.5">Akan tersedia pada Increment 4</p>
    </div>
</div>
