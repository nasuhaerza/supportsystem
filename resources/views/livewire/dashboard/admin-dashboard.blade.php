<div>
    <x-page-header title="Dashboard Administrator" description="Ringkasan sistem dan aktivitas terbaru.">
        <flux:button icon="plus" variant="primary" :href="route('admin.users')" wire:navigate size="sm">
            Tambah Pengguna
        </flux:button>
    </x-page-header>

    {{-- ── User Stats ──────────────────────────────────────────────── --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        <x-stat-card icon="users"           :value="$this->userStats['total_users']"    label="Total Pengguna"   color="blue"   :href="route('admin.users')" />
        <x-stat-card icon="check-circle"    :value="$this->userStats['active_users']"   label="Pengguna Aktif"   color="green"  />
        <x-stat-card icon="x-circle"        :value="$this->userStats['inactive_users']" label="Pengguna Nonaktif" color="zinc"  />
        <x-stat-card icon="building-office-2" :value="$this->userStats['total_divisions']" label="Divisi Aktif" color="indigo" :href="route('admin.divisions')" />
    </div>

    {{-- ── Request Stats ───────────────────────────────────────────── --}}
    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-[#243447]">Ringkasan Pengajuan SDM</h2>
            <a href="{{ route('requests.index') }}" wire:navigate class="text-xs font-medium text-[#2878a8] hover:text-[#1d5f91]">
                Lihat semua →
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            @foreach([
                ['label' => 'Total',       'value' => $this->requestStats['total'],    'color' => 'text-[#243447]'],
                ['label' => 'Pending',     'value' => $this->requestStats['pending'],  'color' => 'text-amber-600'],
                ['label' => 'Approved',    'value' => $this->requestStats['approved'], 'color' => 'text-emerald-600'],
                ['label' => 'Rejected',    'value' => $this->requestStats['rejected'], 'color' => 'text-red-600'],
                ['label' => 'Perlu Revisi','value' => $this->requestStats['revision'], 'color' => 'text-orange-600'],
            ] as $s)
                <div class="text-center">
                    <div class="text-3xl font-bold {{ $s['color'] }}">{{ $s['value'] }}</div>
                    <div class="text-xs text-[#66758a] mt-1">{{ $s['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Requests by Division --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4">Pengajuan per Divisi</h3>
            @forelse($this->requestsByDivision as $item)
                <div class="flex items-center justify-between py-2 border-b border-[#f6f8fb] last:border-0">
                    <span class="text-sm text-[#243447] truncate">{{ $item->division?->name ?? 'Tanpa Divisi' }}</span>
                    <span class="ml-2 shrink-0 rounded-full bg-[#eaf3f9] px-2.5 py-0.5 text-xs font-semibold text-[#1d5f91]">{{ $item->total }}</span>
                </div>
            @empty
                <p class="text-sm text-[#94a3b8] text-center py-4">Belum ada data.</p>
            @endforelse
        </div>

        {{-- Role Summary --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4">Distribusi Role</h3>
            @foreach($this->roleSummary as $role)
                <div class="flex items-center justify-between py-2 border-b border-[#f6f8fb] last:border-0">
                    <span class="text-sm text-[#243447]">{{ $role->display_name }}</span>
                    <span class="rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-semibold text-zinc-600">{{ $role->users_count }}</span>
                </div>
            @endforeach
        </div>

        {{-- Audit Log Recent --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-[#243447]">Aktivitas Terbaru</h3>
                <a href="{{ route('admin.audit-logs') }}" wire:navigate class="text-xs text-[#2878a8] hover:text-[#1d5f91] font-medium">Lihat semua →</a>
            </div>
            <div class="space-y-3">
                @forelse($this->recentLogs as $log)
                    <div class="flex items-start gap-3">
                        <div class="flex size-7 shrink-0 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8]">
                            <flux:icon name="bolt" class="size-3.5" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs text-[#243447] leading-tight">
                                <span class="font-medium">{{ $log->user?->name ?? 'System' }}</span>
                                <span class="text-[#66758a]"> {{ $log->action }} {{ $log->module }}</span>
                            </p>
                            <p class="text-[11px] text-[#94a3b8] mt-0.5">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-[#94a3b8] text-center py-4">Belum ada aktivitas.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="mt-6 rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
        <h3 class="text-sm font-semibold text-[#243447] mb-4">Aksi Cepat</h3>
        <div class="flex flex-wrap gap-3">
            <flux:button icon="user-plus"            :href="route('admin.users')"      wire:navigate size="sm">Kelola Pengguna</flux:button>
            <flux:button icon="shield-check"         :href="route('admin.roles')"      wire:navigate size="sm">Kelola Role</flux:button>
            <flux:button icon="building-office-2"    :href="route('admin.divisions')"  wire:navigate size="sm">Kelola Divisi</flux:button>
            <flux:button icon="document-text"        :href="route('requests.index')"   wire:navigate size="sm">Semua Pengajuan</flux:button>
            <flux:button icon="clipboard-document-list" :href="route('admin.audit-logs')" wire:navigate size="sm">Audit Log</flux:button>
        </div>
    </div>
</div>
