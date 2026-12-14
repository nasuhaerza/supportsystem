<div>
    <x-page-header title="Approval Inbox" :description="'Pengajuan yang menunggu keputusan Anda. Total keputusan: '.$this->decidedCount" />

    <div class="mb-4">
        <flux:input wire:model.live.debounce.300ms="search"
            placeholder="Cari nomor, posisi, atau judul…" icon="magnifying-glass" clearable class="max-w-xs" />
    </div>

    @if($this->pendingRequests->isEmpty())
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-16 text-center">
            <div class="mx-auto mb-4 flex size-16 items-center justify-center rounded-full bg-emerald-50">
                <flux:icon name="check-circle" class="size-8 text-emerald-500" />
            </div>
            <p class="text-base font-semibold text-[#243447]">Semua Sudah Diproses</p>
            <p class="mt-1 text-sm text-[#66758a]">Tidak ada pengajuan yang menunggu keputusan Anda saat ini.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach($this->pendingRequests as $request)
                <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm hover:shadow-md hover:border-[#a9cde9] transition-all duration-150">
                    <div class="flex flex-wrap items-center justify-between gap-4 p-5">
                        <div class="flex items-start gap-4 min-w-0">
                            <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-amber-50">
                                <flux:icon name="clock" class="size-5 text-amber-500" />
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-0.5">
                                    <span class="font-mono text-xs font-semibold text-[#2878a8]">{{ $request->request_number }}</span>
                                    <x-status-badge :status="$request->status" />
                                </div>
                                <p class="text-base font-semibold text-[#243447] leading-tight truncate">{{ $request->position_name }}</p>
                                <p class="text-xs text-[#66758a] mt-0.5">
                                    {{ $request->division?->name }} ·
                                    <span class="font-medium">{{ $request->quantity }} orang</span> ·
                                    diminta oleh {{ $request->requester?->name }}
                                    @if($request->estimated_budget)
                                        · <span class="text-[#2878a8] font-medium">Rp {{ number_format((float) $request->estimated_budget, 0, ',', '.') }}</span>
                                    @endif
                                </p>
                                <p class="text-xs text-[#94a3b8] mt-1">
                                    Disubmit {{ $request->submitted_at?->format('d M Y, H:i') ?? '—' }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('approvals.show', $request) }}" wire:navigate
                           class="flex items-center gap-2 rounded-lg bg-[#123b68] px-4 py-2 text-sm font-medium text-white hover:bg-[#164b7a] transition-colors whitespace-nowrap">
                            <flux:icon name="clipboard-document-check" class="size-4" />
                            Tinjau & Putuskan
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $this->pendingRequests->links() }}</div>
    @endif
</div>
