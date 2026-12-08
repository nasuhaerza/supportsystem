@props([
    'records' => null,   // Collection of ApprovalRecord (with step.role, decider)
    'request' => null,   // ManpowerRequest
])

<div class="flow-root">
    <ul role="list" class="-mb-8">
        @forelse($records as $record)
            <li>
                <div class="relative pb-8">
                    @if(!$loop->last)
                        <span class="absolute left-4 top-4 -bottom-x-4 h-full w-0.5 bg-zinc-200 dark:bg-zinc-700" aria-hidden="true"></span>
                    @endif

                    <div class="relative flex space-x-3">
                        <div>
                            @php
                                $iconColor = match($record->decision->value) {
                                    'approved' => 'bg-green-500',
                                    'rejected' => 'bg-red-500',
                                    'revision_required' => 'bg-orange-500',
                                    default => 'bg-zinc-400',
                                };
                                $icon = match($record->decision->value) {
                                    'approved' => 'check',
                                    'rejected' => 'x-mark',
                                    'revision_required' => 'arrow-path',
                                    default => 'ellipsis-horizontal',
                                };
                            @endphp

                            <span class="flex h-8 w-8 items-center justify-center rounded-full {{ $iconColor }} ring-4 ring-white dark:ring-zinc-900">
                                <flux:icon :name="$icon" class="size-4 text-white" />
                            </span>
                        </div>

                        <div class="min-w-0 flex-1 pt-1.5">
                            <div>
                                <p class="text-sm text-zinc-900 dark:text-zinc-100">
                                    <span class="font-medium">{{ $record->decider?->name ?? '—' }}</span>
                                    <span class="text-zinc-500">
                                        — {{ $record->decision->label() }} ({{ $record->step?->step_name ?? 'Tahap ' . $record->approval_step_id }})
                                    </span>
                                </p>

                                @if($record->notes)
                                    <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-800 rounded-lg px-3 py-2">
                                        "{{ $record->notes }}"
                                    </p>
                                @endif

                                <p class="mt-1 text-xs text-zinc-400">
                                    {{ $record->decided_at->format('d M Y, H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        @empty
            <li class="text-sm text-zinc-400 py-4">Belum ada riwayat approval.</li>
        @endforelse

        {{-- Current pending stage (if any) --}}
        @if($request && $request->isPendingApproval())
            <li>
                <div class="relative pb-4">
                    <div class="relative flex space-x-3">
                        <div>
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-yellow-400 ring-4 ring-white dark:ring-zinc-900 animate-pulse">
                                <flux:icon name="clock" class="size-4 text-white" />
                            </span>
                        </div>
                        <div class="min-w-0 flex-1 pt-1.5">
                            <p class="text-sm text-zinc-700 dark:text-zinc-300">
                                <span class="font-medium">Menunggu keputusan</span>
                                <span class="text-zinc-500"> — {{ $request->status->label() }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </li>
        @endif
    </ul>
</div>
