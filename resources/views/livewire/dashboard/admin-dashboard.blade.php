<div class="space-y-6">
    <div>
        <flux:heading size="xl">Dashboard Administrator</flux:heading>
        <flux:subheading>Selamat datang, {{ auth()->user()->name }}.</flux:subheading>
    </div>

    {{-- ── User Stats ──────────────────────────────────────────────────────── --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['icon' => 'users',           'value' => $this->userStats['total_users'],    'label' => 'Total Pengguna',   'color' => 'blue'],
            ['icon' => 'check-circle',    'value' => $this->userStats['active_users'],   'label' => 'Pengguna Aktif',   'color' => 'green'],
            ['icon' => 'x-circle',        'value' => $this->userStats['inactive_users'], 'label' => 'Pengguna Nonaktif','color' => 'red'],
            ['icon' => 'building-office', 'value' => $this->userStats['total_divisions'],'label' => 'Divisi Aktif',    'color' => 'purple'],
        ] as $s)
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-{{ $s['color'] }}-100 p-2 dark:bg-{{ $s['color'] }}-900">
                        <flux:icon :name="$s['icon']" class="size-5 text-{{ $s['color'] }}-600 dark:text-{{ $s['color'] }}-400" />
                    </div>
                    <div>
                        <div class="text-2xl font-bold">{{ $s['value'] }}</div>
                        <div class="text-xs text-zinc-500">{{ $s['label'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ── Request Stats ───────────────────────────────────────────────────── --}}
    <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:heading size="lg" class="mb-4">Ringkasan Pengajuan SDM</flux:heading>
        <div class="grid gap-4 sm:grid-cols-5">
            @foreach([
                ['label' => 'Total',   'value' => $this->requestStats['total'],    'color' => 'zinc'],
                ['label' => 'Pending', 'value' => $this->requestStats['pending'],  'color' => 'yellow'],
                ['label' => 'Approved','value' => $this->requestStats['approved'], 'color' => 'green'],
                ['label' => 'Rejected','value' => $this->requestStats['rejected'], 'color' => 'red'],
                ['label' => 'Revisi',  'value' => $this->requestStats['revision'], 'color' => 'orange'],
            ] as $s)
                <div class="text-center">
                    <div class="text-2xl font-bold">{{ $s['value'] }}</div>
                    <div class="text-xs text-zinc-500">{{ $s['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- ── Requests by Division ────────────────────────────────────────── --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg" class="mb-4">Pengajuan per Divisi</flux:heading>
            <div class="space-y-3">
                @forelse($this->requestsByDivision as $item)
                    <div class="flex items-center justify-between text-sm">
                        <span>{{ $item->division?->name ?? 'Tidak diketahui' }}</span>
                        <flux:badge size="sm" variant="pill">{{ $item->total }}</flux:badge>
                    </div>
                @empty
                    <div class="text-sm text-zinc-400">Belum ada data.</div>
                @endforelse
            </div>
        </div>

        {{-- ── Role Summary ─────────────────────────────────────────────────── --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg" class="mb-4">Distribusi Role</flux:heading>
            <div class="space-y-3">
                @foreach($this->roleSummary as $role)
                    <div class="flex items-center justify-between">
                        <span class="text-sm">{{ $role->display_name }}</span>
                        <flux:badge size="sm" variant="pill">{{ $role->users_count }} pengguna</flux:badge>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ── Recent Audit Logs ────────────────────────────────────────────── --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="mb-4 flex items-center justify-between">
                <flux:heading size="lg">Aktivitas Terbaru</flux:heading>
                <flux:link :href="route('admin.audit-logs')" wire:navigate class="text-sm">Lihat semua →</flux:link>
            </div>
            <div class="space-y-3">
                @forelse($this->recentLogs as $log)
                    <div class="flex items-center gap-3 text-sm">
                        <div class="w-20 shrink-0 text-xs text-zinc-400">{{ $log->created_at->diffForHumans() }}</div>
                        <div class="min-w-0 flex-1">
                            <span class="font-medium">{{ $log->user?->name ?? 'System' }}</span>
                            <span class="text-zinc-500"> — {{ $log->action }} {{ $log->module }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-sm text-zinc-400">Belum ada aktivitas.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── Quick Actions ────────────────────────────────────────────────────── --}}
    <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:heading size="lg" class="mb-4">Aksi Cepat</flux:heading>
        <div class="flex flex-wrap gap-3">
            <flux:button icon="user-plus" :href="route('admin.users')" wire:navigate>Kelola Pengguna</flux:button>
            <flux:button icon="shield-check" :href="route('admin.roles')" wire:navigate>Kelola Role</flux:button>
            <flux:button icon="building-office" :href="route('admin.divisions')" wire:navigate>Kelola Divisi</flux:button>
            <flux:button icon="document-text" :href="route('requests.index')" wire:navigate>Semua Pengajuan</flux:button>
            <flux:button icon="clipboard-document-list" :href="route('admin.audit-logs')" wire:navigate>Audit Log</flux:button>
        </div>
    </div>
</div>
