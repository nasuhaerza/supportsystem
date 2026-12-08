<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <flux:heading size="xl">Approval Inbox</flux:heading>
            <flux:subheading>
                Pengajuan yang menunggu keputusan Anda.
                @if($this->decidedCount > 0)
                    · Total keputusan tercatat: {{ $this->decidedCount }}
                @endif
            </flux:subheading>
        </div>
    </div>

    <div class="mb-4">
        <flux:input wire:model.live.debounce.300ms="search"
            placeholder="Cari nomor, posisi, atau judul…" icon="magnifying-glass" clearable class="max-w-sm" />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>No. Pengajuan</flux:table.column>
            <flux:table.column>Posisi</flux:table.column>
            <flux:table.column>Divisi</flux:table.column>
            <flux:table.column>Pemohon</flux:table.column>
            <flux:table.column>Qty</flux:table.column>
            <flux:table.column>Est. Anggaran</flux:table.column>
            <flux:table.column>Tanggal</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse($this->pendingRequests as $request)
                <flux:table.row :key="$request->id">
                    <flux:table.cell class="font-mono text-xs">
                        {{ $request->request_number }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="font-medium text-sm">{{ $request->position_name }}</div>
                        <div class="text-xs text-zinc-500">{{ $request->title }}</div>
                    </flux:table.cell>
                    <flux:table.cell class="text-sm">{{ $request->division?->name }}</flux:table.cell>
                    <flux:table.cell class="text-sm">{{ $request->requester?->name }}</flux:table.cell>
                    <flux:table.cell class="text-sm">{{ $request->quantity }}</flux:table.cell>
                    <flux:table.cell class="text-sm">
                        @if($request->estimated_budget)
                            Rp {{ number_format((float) $request->estimated_budget, 0, ',', '.') }}
                        @else
                            —
                        @endif
                    </flux:table.cell>
                    <flux:table.cell class="text-xs text-zinc-500">
                        {{ $request->submitted_at?->format('d M Y') ?? $request->created_at->format('d M Y') }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="xs" variant="primary" icon="clipboard-document-check"
                            :href="route('approvals.show', $request)" wire:navigate>
                            Tinjau
                        </flux:button>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="8" class="py-12 text-center text-zinc-400">
                        <flux:icon name="check-circle" class="mx-auto mb-2 size-10 opacity-40" />
                        <div>Tidak ada pengajuan menunggu keputusan Anda. Semua sudah diproses.</div>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <div class="mt-4">{{ $this->pendingRequests->links() }}</div>
</div>
