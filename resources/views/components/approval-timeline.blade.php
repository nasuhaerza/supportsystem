@props([
    'records' => null,
    'request' => null,
])

<ol class="relative space-y-5">
    {{-- Approval steps waterfall --}}
    @php
        $stepLabels = [1 => 'SDM Review', 2 => 'Finance Review', 3 => 'Pimpinan Approval'];
        $maxStep = $request?->current_approval_step ?? 0;
        $requestStatus = $request?->status;
    @endphp

    @forelse($records as $record)
        <li class="flex gap-4">
            {{-- Timeline dot --}}
            <div class="relative flex flex-col items-center">
                @php
                    $dotClass = match($record->decision?->value ?? '') {
                        'approved'          => 'bg-emerald-500 ring-emerald-100',
                        'rejected'          => 'bg-red-500 ring-red-100',
                        'revision_required' => 'bg-orange-500 ring-orange-100',
                        default             => 'bg-zinc-400 ring-zinc-100',
                    };
                    $icon = match($record->decision?->value ?? '') {
                        'approved'          => 'check',
                        'rejected'          => 'x-mark',
                        'revision_required' => 'arrow-path',
                        default             => 'ellipsis-horizontal',
                    };
                @endphp
                <div class="flex size-8 shrink-0 items-center justify-center rounded-full {{ $dotClass }} ring-4 shadow-sm">
                    <flux:icon :name="$icon" class="size-3.5 text-white" />
                </div>
                @if(!$loop->last || ($request && $request->isPendingApproval()))
                    <div class="mt-1 w-px flex-1 bg-zinc-200 min-h-[16px]"></div>
                @endif
            </div>

            {{-- Content --}}
            <div class="flex-1 pb-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <span class="text-sm font-semibold text-[#243447]">{{ $record->decider?->name ?? '—' }}</span>
                        <span class="text-sm text-[#66758a]"> · {{ $record->step?->step_name ?? 'Tahap '.$record->approval_step_id }}</span>
                    </div>
                    <x-status-badge :status="$record->decision" size="sm" />
                </div>
                @if($record->notes)
                    <div class="mt-2 rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2">
                        <p class="text-xs text-[#66758a] italic leading-relaxed">"{{ $record->notes }}"</p>
                    </div>
                @endif
                <p class="mt-1.5 text-xs text-[#94a3b8]">{{ $record->decided_at->format('d M Y, H:i') }}</p>
            </div>
        </li>
    @empty
        <li class="text-sm text-[#94a3b8] py-2 text-center">Belum ada riwayat approval.</li>
    @endforelse

    {{-- Current pending state --}}
    @if($request && $request->isPendingApproval())
        <li class="flex gap-4">
            <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-amber-400 ring-4 ring-amber-100 animate-pulse">
                <flux:icon name="clock" class="size-3.5 text-white" />
            </div>
            <div class="flex-1 pt-1">
                <span class="text-sm font-semibold text-amber-700">Menunggu Keputusan</span>
                <span class="text-sm text-[#66758a]"> · {{ $request->status->label() }}</span>
            </div>
        </li>
    @endif
</ol>
