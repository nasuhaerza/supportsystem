<div class="space-y-6">
    <div>
        <flux:heading size="xl">Dashboard Finance</flux:heading>
        <flux:subheading>Selamat datang, {{ auth()->user()->name }}.</flux:subheading>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:icon name="clock" class="size-5 mb-2 text-yellow-500" />
            <div class="text-2xl font-bold">{{ $this->stats['pending_finance'] }}</div>
            <div class="text-xs text-zinc-500">Pengajuan Menunggu Finance</div>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:icon name="clipboard-document-check" class="size-5 mb-2 text-blue-500" />
            <div class="text-2xl font-bold">{{ $this->stats['decided'] }}</div>
            <div class="text-xs text-zinc-500">Keputusan Telah Anda Berikan</div>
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
            <flux:heading size="lg">Pengajuan Menunggu Review Anggaran</flux:heading>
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
                            {{ $request->division?->name }} ·
                            @if($request->estimated_budget)
                                Est. Rp {{ number_format((float) $request->estimated_budget, 0, ',', '.') }}
                            @else
                                Est. —
                            @endif
                        </div>
                    </div>
                    <flux:button size="xs" variant="primary" :href="route('approvals.show', $request)" wire:navigate>
                        Tinjau
                    </flux:button>
                </div>
            @empty
                <div class="text-sm text-zinc-400 py-4 text-center">
                    Tidak ada pengajuan menunggu review anggaran.
                </div>
            @endforelse
        </div>
    </div>

    {{-- ── Profile ────────────────────────────────────────────────────────── --}}
    <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="flex items-center gap-4">
            <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" size="lg" />
            <div>
                <div class="font-semibold text-lg">{{ auth()->user()->name }}</div>
                <div class="text-sm text-zinc-500">{{ auth()->user()->email }}</div>
                <div class="mt-1 flex gap-2">
                    @foreach(auth()->user()->roles as $role)
                        <flux:badge size="sm" variant="pill">{{ $role->display_name }}</flux:badge>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
