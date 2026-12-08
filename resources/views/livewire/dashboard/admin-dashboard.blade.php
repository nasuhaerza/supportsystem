<div class="space-y-6">
    <div>
        <flux:heading size="xl">Dashboard Administrator</flux:heading>
        <flux:subheading>Selamat datang, {{ auth()->user()->name }}.</flux:subheading>
    </div>

    {{-- ── Stats Cards ─────────────────────────────────────────────────── --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                    <flux:icon name="users" class="size-5 text-blue-600 dark:text-blue-400" />
                </div>
                <div>
                    <div class="text-2xl font-bold">{{ $this->stats['total_users'] }}</div>
                    <div class="text-xs text-zinc-500">Total Pengguna</div>
                </div>
            </div>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-green-100 p-2 dark:bg-green-900">
                    <flux:icon name="check-circle" class="size-5 text-green-600 dark:text-green-400" />
                </div>
                <div>
                    <div class="text-2xl font-bold">{{ $this->stats['active_users'] }}</div>
                    <div class="text-xs text-zinc-500">Pengguna Aktif</div>
                </div>
            </div>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-red-100 p-2 dark:bg-red-900">
                    <flux:icon name="x-circle" class="size-5 text-red-600 dark:text-red-400" />
                </div>
                <div>
                    <div class="text-2xl font-bold">{{ $this->stats['inactive_users'] }}</div>
                    <div class="text-xs text-zinc-500">Pengguna Nonaktif</div>
                </div>
            </div>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-purple-100 p-2 dark:bg-purple-900">
                    <flux:icon name="building-office" class="size-5 text-purple-600 dark:text-purple-400" />
                </div>
                <div>
                    <div class="text-2xl font-bold">{{ $this->stats['total_divisions'] }}</div>
                    <div class="text-xs text-zinc-500">Divisi Aktif</div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- ── Role Summary ─────────────────────────────────────────────── --}}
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

        {{-- ── Recent Audit Logs ────────────────────────────────────────── --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="mb-4 flex items-center justify-between">
                <flux:heading size="lg">Aktivitas Terbaru</flux:heading>
                <flux:link :href="route('admin.audit-logs')" wire:navigate class="text-sm">
                    Lihat semua →
                </flux:link>
            </div>
            <div class="space-y-3">
                @forelse($this->recentLogs as $log)
                    <div class="flex items-center gap-3 text-sm">
                        <div class="w-24 shrink-0 text-xs text-zinc-400">
                            {{ $log->created_at->diffForHumans() }}
                        </div>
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

    {{-- ── Quick Actions ────────────────────────────────────────────────── --}}
    <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:heading size="lg" class="mb-4">Aksi Cepat</flux:heading>
        <div class="flex flex-wrap gap-3">
            <flux:button icon="user-plus" :href="route('admin.users')" wire:navigate>
                Kelola Pengguna
            </flux:button>
            <flux:button icon="shield-check" :href="route('admin.roles')" wire:navigate>
                Kelola Role
            </flux:button>
            <flux:button icon="building-office" :href="route('admin.divisions')" wire:navigate>
                Kelola Divisi
            </flux:button>
            <flux:button icon="clipboard-document-list" :href="route('admin.audit-logs')" wire:navigate>
                Lihat Audit Log
            </flux:button>
        </div>
    </div>
</div>

