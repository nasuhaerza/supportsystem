<div class="space-y-6">
    <div>
        <flux:heading size="xl">Dashboard SDM</flux:heading>
        <flux:subheading>Selamat datang, {{ auth()->user()->name }}.</flux:subheading>
    </div>

    {{-- ── Stats ──────────────────────────────────────────────────────────── --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:icon name="clock" class="size-5 mb-2 text-yellow-500" />
            <div class="text-2xl font-bold">{{ $this->stats['pending_sdm'] }}</div>
            <div class="text-xs text-zinc-500">Menunggu Pemeriksaan SDM</div>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:icon name="clipboard-document-check" class="size-5 mb-2 text-blue-500" />
            <div class="text-2xl font-bold">{{ $this->stats['reviewed'] }}</div>
            <div class="text-xs text-zinc-500">Sudah Diperiksa SDM</div>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:icon name="arrow-path" class="size-5 mb-2 text-orange-500" />
            <div class="text-2xl font-bold">{{ $this->stats['needs_revision'] }}</div>
            <div class="text-xs text-zinc-500">Memerlukan Revisi</div>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:icon name="check-circle" class="size-5 mb-2 text-green-500" />
            <div class="text-2xl font-bold">{{ $this->stats['fully_approved'] }}</div>
            <div class="text-xs text-zinc-500">Disetujui Semua Tahap</div>
        </div>
    </div>

    {{-- ── Pending queue ──────────────────────────────────────────────────── --}}
    <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="mb-4 flex items-center justify-between">
            <flux:heading size="lg">Pengajuan Menunggu Pemeriksaan Anda</flux:heading>
            <flux:link :href="route('approvals.index')" wire:navigate class="text-sm">
                Buka Approval Inbox →
            </flux:link>
        </div>

        <div class="space-y-3">
            @forelse($this->pendingRequests as $request)
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <flux:link :href="route('approvals.show', $request)" wire:navigate class="text-sm font-medium">
                            {{ $request->request_number }} — {{ $request->position_name }}
                        </flux:link>
                        <div class="text-xs text-zinc-500">
                            {{ $request->division?->name }} · {{ $request->requester?->name }} · {{ $request->quantity }} orang
                        </div>
                    </div>
                    <flux:button size="xs" variant="primary" :href="route('approvals.show', $request)" wire:navigate>
                        Tinjau
                    </flux:button>
                </div>
            @empty
                <div class="text-sm text-zinc-400 py-4 text-center">
                    Tidak ada pengajuan menunggu pemeriksaan.
                </div>
            @endforelse
        </div>
    </div>

    {{-- ── Coming soon modules ────────────────────────────────────────────── --}}
    <div class="grid gap-4 sm:grid-cols-3">
        @foreach([
            ['icon' => 'briefcase',  'label' => 'Kelola Lowongan'],
            ['icon' => 'user-group','label' => 'Kelola Kandidat'],
            ['icon' => 'chart-bar', 'label' => 'Seleksi AHP-TOPSIS'],
        ] as $item)
            <div class="rounded-xl border border-dashed border-zinc-300 bg-zinc-50 p-6 text-center dark:border-zinc-600 dark:bg-zinc-800/50">
                <flux:icon :name="$item['icon']" class="mx-auto mb-2 size-8 text-zinc-300 dark:text-zinc-600" />
                <div class="font-medium text-sm">{{ $item['label'] }}</div>
                <flux:badge size="sm" variant="pill" class="mt-2">Segera</flux:badge>
            </div>
        @endforeach
    </div>
</div>
