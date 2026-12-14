<div>
    <x-page-header title="Dashboard" description="Pantau status pengajuan kebutuhan SDM Anda.">
        <flux:button icon="plus" variant="primary" :href="route('requests.create')" wire:navigate size="sm">
            Buat Pengajuan
        </flux:button>
    </x-page-header>

    {{-- Stats --}}
    <div class="grid gap-4 grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 mb-6">
        <x-stat-card icon="document-text" :value="$this->stats['total']"    label="Total"         color="blue"   :href="route('requests.index')" />
        <x-stat-card icon="pencil"        :value="$this->stats['draft']"    label="Draft"         color="zinc"   />
        <x-stat-card icon="clock"         :value="$this->stats['pending']"  label="Pending"       color="amber"  />
        <x-stat-card icon="check-circle"  :value="$this->stats['approved']" label="Approved"      color="green"  />
        <x-stat-card icon="x-circle"      :value="$this->stats['rejected']" label="Rejected"      color="red"    />
        <x-stat-card icon="arrow-path"    :value="$this->stats['revision']" label="Perlu Revisi"  color="orange" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Profile card --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4">Profil Saya</h3>
            <div class="flex items-center gap-4">
                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#123b68] text-white text-base font-bold">
                    {{ auth()->user()->initials() }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-[#243447] truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-[#66758a] truncate">{{ auth()->user()->email }}</p>
                    @if(auth()->user()->division)
                        <span class="mt-1.5 inline-flex items-center rounded-full bg-[#eaf3f9] px-2.5 py-0.5 text-[11px] font-medium text-[#1d5f91]">
                            {{ auth()->user()->division->name }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Recent requests --}}
        <div class="lg:col-span-2 rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-[#243447]">Pengajuan Terbaru</h3>
                <a href="{{ route('requests.index') }}" wire:navigate class="text-xs font-medium text-[#2878a8] hover:text-[#1d5f91]">Lihat semua →</a>
            </div>
            <div class="space-y-2">
                @forelse($this->recentRequests as $request)
                    <a href="{{ route('requests.show', $request) }}" wire:navigate
                       class="flex items-center justify-between gap-3 rounded-lg px-3 py-2.5 hover:bg-[#f6f8fb] transition-colors">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-[#243447] truncate">{{ $request->position_name }}</p>
                            <p class="text-xs text-[#66758a] truncate">{{ $request->request_number }} · {{ $request->division?->name }}</p>
                        </div>
                        <x-status-badge :status="$request->status" />
                    </a>
                @empty
                    <div class="flex flex-col items-center py-8 text-center">
                        <flux:icon name="document-text" class="size-10 text-[#e5eaf0] mb-2" />
                        <p class="text-sm text-[#94a3b8]">Belum ada pengajuan.</p>
                        <a href="{{ route('requests.create') }}" wire:navigate class="mt-2 text-xs font-medium text-[#2878a8]">
                            Buat pengajuan pertama Anda →
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
