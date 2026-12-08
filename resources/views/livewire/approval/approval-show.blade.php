<div>
    {{-- Breadcrumb --}}
    <div class="mb-4 text-sm text-zinc-500">
        <flux:link :href="route('approvals.index')" wire:navigate>Approval Inbox</flux:link>
        <span class="mx-1">/</span>
        <span class="text-zinc-900 dark:text-zinc-100">{{ $manpowerRequest->request_number }}</span>
    </div>

    {{-- Header --}}
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <flux:heading size="xl">{{ $manpowerRequest->title }}</flux:heading>
                <x-status-badge :status="$manpowerRequest->status" />
            </div>
            <flux:subheading>
                {{ $manpowerRequest->request_number }} ·
                {{ $manpowerRequest->division?->name }} ·
                diajukan oleh {{ $manpowerRequest->requester?->name }}
            </flux:subheading>
        </div>

        {{-- Decision actions: only while this request is pending for the current user's stage --}}
        @can('decide', $manpowerRequest)
            <div class="flex flex-wrap gap-2">
                <flux:button icon="check" variant="primary" wire:click="openDecision('approved')">
                    Setujui
                </flux:button>
                <flux:button icon="arrow-path" variant="subtle" wire:click="openDecision('revision_required')">
                    Minta Revisi
                </flux:button>
                <flux:button icon="x-mark" variant="danger" wire:click="openDecision('rejected')">
                    Tolak
                </flux:button>
            </div>
        @endcan
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- ── Main: request info ───────────────────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="md" class="mb-4">Informasi Kebutuhan</flux:heading>

                <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2 text-sm">
                    <div>
                        <dt class="text-zinc-500">Posisi</dt>
                        <dd class="font-medium">{{ $manpowerRequest->position_name }} ({{ $manpowerRequest->job_category->label() }})</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Jenis Hubungan Kerja</dt>
                        <dd class="font-medium">{{ $manpowerRequest->employment_type->label() }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Jumlah Tenaga</dt>
                        <dd class="font-medium">{{ $manpowerRequest->quantity }} orang</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Lokasi Kerja</dt>
                        <dd class="font-medium">{{ $manpowerRequest->work_location ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Pendidikan Minimal</dt>
                        <dd class="font-medium">{{ $manpowerRequest->required_education_level?->label() ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Pengalaman Minimal</dt>
                        <dd class="font-medium">
                            {{ $manpowerRequest->required_experience_years !== null ? $manpowerRequest->required_experience_years . ' tahun' : '—' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Estimasi Gaji / Orang</dt>
                        <dd class="font-medium">
                            {{ $manpowerRequest->estimated_salary ? 'Rp ' . number_format((float) $manpowerRequest->estimated_salary, 0, ',', '.') : '—' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Estimasi Total Anggaran</dt>
                        <dd class="font-medium">
                            {{ $manpowerRequest->estimated_budget ? 'Rp ' . number_format((float) $manpowerRequest->estimated_budget, 0, ',', '.') : '—' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Target Mulai</dt>
                        <dd class="font-medium">{{ $manpowerRequest->target_start_date?->format('d M Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Disubmit</dt>
                        <dd class="font-medium">{{ $manpowerRequest->submitted_at?->format('d M Y, H:i') ?? '—' }}</dd>
                    </div>
                </dl>

                <div class="mt-4">
                    <dt class="text-zinc-500 text-sm">Alasan Kebutuhan</dt>
                    <p class="mt-1 text-sm whitespace-pre-line">{{ $manpowerRequest->reason }}</p>
                </div>

                @if($manpowerRequest->job_description)
                    <div class="mt-4">
                        <dt class="text-zinc-500 text-sm">Deskripsi Pekerjaan</dt>
                        <p class="mt-1 text-sm whitespace-pre-line">{{ $manpowerRequest->job_description }}</p>
                    </div>
                @endif

                @if($manpowerRequest->required_skills)
                    <div class="mt-4">
                        <dt class="text-zinc-500 text-sm">Keterampilan Wajib</dt>
                        <p class="mt-1 text-sm whitespace-pre-line">{{ $manpowerRequest->required_skills }}</p>
                    </div>
                @endif
            </div>

            {{-- Requirements --}}
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="md" class="mb-4">Persyaratan</flux:heading>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-2">Wajib</div>
                        <div class="space-y-2">
                            @forelse($manpowerRequest->mandatoryRequirements as $req)
                                <div class="flex gap-2 text-sm">
                                    <flux:icon name="check-circle" class="size-4 text-red-500 shrink-0 mt-0.5" />
                                    <div>
                                        <div>{{ $req->description }}</div>
                                        <div class="text-xs text-zinc-400">{{ $req->requirement_type->label() }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-sm text-zinc-400">Tidak ada.</div>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-2">Tambahan</div>
                        <div class="space-y-2">
                            @forelse($manpowerRequest->additionalRequirements as $req)
                                <div class="flex gap-2 text-sm">
                                    <flux:icon name="plus-circle" class="size-4 text-blue-500 shrink-0 mt-0.5" />
                                    <div>
                                        <div>{{ $req->description }}</div>
                                        <div class="text-xs text-zinc-400">{{ $req->requirement_type->label() }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-sm text-zinc-400">Tidak ada.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Sidebar: approval timeline ──────────────────────────────────── --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="md" class="mb-4">Riwayat Approval</flux:heading>
            <x-approval-timeline :records="$manpowerRequest->approvalRecords" :request="$manpowerRequest" />
        </div>
    </div>

    {{-- Decision modal --}}
    <flux:modal wire:model="showDecisionModal" class="max-w-md">
        <div class="p-1">
            <flux:heading class="mb-1">
                @if($decision === 'approved')
                    Setujui Pengajuan
                @elseif($decision === 'rejected')
                    Tolak Pengajuan
                @else
                    Minta Revisi
                @endif
            </flux:heading>

            <flux:subheading class="mb-4">
                @if($decision === 'approved')
                    Pengajuan akan diteruskan ke tahap berikutnya.
                @elseif($decision === 'rejected')
                    Penolakan menghentikan proses approval. Catatan wajib diisi.
                @else
                    Pengajuan akan dikembalikan ke pemohon untuk diperbaiki. Catatan wajib diisi.
                @endif
            </flux:subheading>

            <flux:textarea wire:model="notes"
                label="{{ $decision === 'approved' ? 'Catatan (opsional)' : 'Catatan (wajib)' }}"
                rows="4"
                placeholder="{{ $decision === 'approved' ? 'Catatan tambahan…' : 'Jelaskan alasan atau bagian yang perlu diperbaiki…' }}" />

            <div class="mt-6 flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showDecisionModal', false)">Batal</flux:button>

                <flux:button
                    :variant="$decision === 'rejected' ? 'danger' : 'primary'"
                    wire:click="submitDecision"
                    wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submitDecision">
                        @if($decision === 'approved')
                            Setujui
                        @elseif($decision === 'rejected')
                            Tolak Pengajuan
                        @else
                            Minta Revisi
                        @endif
                    </span>
                    <span wire:loading wire:target="submitDecision">Menyimpan…</span>
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>
