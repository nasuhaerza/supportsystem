<div class="space-y-6">
    <div class="flex items-start justify-between">
        <div>
            <flux:heading size="xl">Dashboard</flux:heading>
            <flux:subheading>Selamat datang, {{ auth()->user()->name }}.</flux:subheading>
        </div>
        <flux:button icon="plus" variant="primary" :href="route('requests.create')" wire:navigate>
            Buat Pengajuan
        </flux:button>
    </div>

    {{-- ── Request Stats ────────────────────────────────────────────────── --}}
    <div class="grid gap-4 sm:grid-cols-3 lg:grid-cols-6">
        @foreach([
            ['label' => 'Total', 'value' => $this->stats['total'], 'color' => 'blue',   'icon' => 'document-text'],
            ['label' => 'Draft', 'value' => $this->stats['draft'], 'color' => 'zinc',   'icon' => 'pencil'],
            ['label' => 'Pending', 'value' => $this->stats['pending'], 'color' => 'yellow', 'icon' => 'clock'],
            ['label' => 'Approved', 'value' => $this->stats['approved'], 'color' => 'green', 'icon' => 'check-circle'],
            ['label' => 'Rejected', 'value' => $this->stats['rejected'], 'color' => 'red',   'icon' => 'x-circle'],
            ['label' => 'Revisi', 'value' => $this->stats['revision'], 'color' => 'orange', 'icon' => 'arrow-path'],
        ] as $stat)
            <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:icon :name="$stat['icon']" class="size-5 mb-2 text-{{ $stat['color'] }}-500" />
                <div class="text-2xl font-bold">{{ $stat['value'] }}</div>
                <div class="text-xs text-zinc-500">{{ $stat['label'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- ── Profile Card ─────────────────────────────────────────────────── --}}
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
                    @if(auth()->user()->division)
                        <flux:badge size="sm" variant="pill" color="blue">
                            {{ auth()->user()->division->name }}
                        </flux:badge>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── Recent requests ───────────────────────────────────────────────── --}}
    <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="mb-4 flex items-center justify-between">
            <flux:heading size="lg">Pengajuan Terbaru</flux:heading>
            <flux:link :href="route('requests.index')" wire:navigate class="text-sm">
                Lihat semua →
            </flux:link>
        </div>

        <div class="space-y-3">
            @forelse($this->recentRequests as $request)
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <flux:link :href="route('requests.show', $request)" wire:navigate class="text-sm font-medium">
                            {{ $request->request_number }}
                        </flux:link>
                        <div class="text-xs text-zinc-500 truncate">{{ $request->position_name }} · {{ $request->division?->name }}</div>
                    </div>
                    <x-status-badge :status="$request->status" />
                </div>
            @empty
                <div class="text-sm text-zinc-400 py-4 text-center">
                    Belum ada pengajuan. Klik "Buat Pengajuan" untuk memulai.
                </div>
            @endforelse
        </div>
    </div>
</div>
