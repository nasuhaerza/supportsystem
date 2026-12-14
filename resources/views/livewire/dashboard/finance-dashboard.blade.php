<div>
    <x-page-header title="Dashboard Finance" description="Pantau pengajuan yang memerlukan persetujuan anggaran." />

    <div class="grid gap-4 sm:grid-cols-3 mb-6">
        <x-stat-card icon="clock"              :value="$this->stats['pending_finance']" label="Menunggu Review"     color="amber" />
        <x-stat-card icon="clipboard-document-check" :value="$this->stats['decided']"  label="Keputusan Diberikan" color="blue"  />
        <x-stat-card icon="check-circle"       :value="$this->stats['fully_approved']" label="Disetujui Semua"      color="green" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Profile --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4">Profil Saya</h3>
            <div class="flex items-center gap-4">
                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#123b68] text-white text-base font-bold">
                    {{ auth()->user()->initials() }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-[#243447] truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-[#66758a] truncate">{{ auth()->user()->email }}</p>
                    <span class="mt-1.5 inline-flex rounded-full bg-[#eaf3f9] px-2.5 py-0.5 text-[11px] font-medium text-[#1d5f91]">Staff Finance</span>
                </div>
            </div>
        </div>

        {{-- Pending queue --}}
        <div class="lg:col-span-2 rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-[#243447]">Menunggu Review Anggaran</h3>
                <a href="{{ route('approvals.index') }}" wire:navigate class="text-xs font-medium text-[#2878a8]">Approval Inbox →</a>
            </div>
            <div class="space-y-2">
                @forelse($this->pendingRequests as $request)
                    <a href="{{ route('approvals.show', $request) }}" wire:navigate
                       class="flex items-center justify-between gap-3 rounded-lg px-3 py-2.5 hover:bg-[#f6f8fb] transition-colors">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-[#243447] truncate">{{ $request->position_name }}</p>
                            <p class="text-xs text-[#66758a]">
                                {{ $request->division?->name }}
                                @if($request->estimated_budget)
                                    · <span class="text-[#2878a8]">Rp {{ number_format((float) $request->estimated_budget, 0, ',', '.') }}</span>
                                @endif
                            </p>
                        </div>
                        <flux:button size="xs" variant="primary">Tinjau</flux:button>
                    </a>
                @empty
                    <div class="flex flex-col items-center py-8 text-center">
                        <flux:icon name="check-circle" class="size-10 text-[#e5eaf0] mb-2" />
                        <p class="text-sm text-[#94a3b8]">Tidak ada pengajuan menunggu.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
