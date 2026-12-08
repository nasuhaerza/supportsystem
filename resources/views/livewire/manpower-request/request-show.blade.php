<div>
    {{-- Breadcrumb --}}
    <div class="mb-4 text-sm text-zinc-500">
        <flux:link :href="route('requests.index')" wire:navigate>Pengajuan</flux:link>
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
                Dibuat {{ $manpowerRequest->created_at->format('d M Y, H:i') }} oleh
                {{ $manpowerRequest->requester?->name }}
            </flux:subheading>
        </div>

        {{-- Requester actions --}}
        <div class="flex flex-wrap gap-2">
            @can('update', $manpowerRequest)
                <flux:button icon="pencil" :href="route('requests.edit', $manpowerRequest)" wire:navigate>
                    Edit
                </flux:button>
            @endcan

            @if($manpowerRequest->status === \App\Enums\RequestStatus::Draft)
                @can('submit', $manpowerRequest)
                    <flux:button icon="paper-airplane" variant="primary" wire:click="submit" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">Kirim ke SDM</span>
                        <span wire:loading wire:target="submit">Mengirim…</span>
                    </flux:button>
                @endcan
            @endif

            @if($manpowerRequest->status === \App\Enums\RequestStatus::RevisionRequired)
                @can('resubmit', $manpowerRequest)
                    <flux:button icon="arrow-path" variant="primary" wire:click="resubmit" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="resubmit">Kirim Ulang</span>
                        <span wire:loading wire:target="resubmit">Mengirim…</span>
                    </flux:button>
                @endcan
            @endif

            @can('cancel', $manpowerRequest)
                <flux:button icon="x-mark" variant="danger" wire:click="confirmCancel">
                    Batalkan
                </flux:button>
            @endcan
        </div>
    </div>

    {{-- Revision notice --}}
    @if($manpowerRequest->status === \App\Enums\RequestStatus::RevisionRequired)
        <div class="mb-5 rounded-xl border border-orange-200 bg-orange-50 dark:border-orange-800 dark:bg-orange-900/30 p-4">
            <div class="flex gap-3">
                <flux:icon name="exclamation-triangle" class="size-5 text-orange-500 shrink-0" />
                <div>
                    <div class="font-medium text-orange-800 dark:text-orange-200">Pengajuan Memerlukan Revisi</div>
                    <div class="text-sm text-orange-700 dark:text-orange-300">
                        Perbaiki data pengajuan, lalu kirim ulang. Proses akan berlanjut dari
                        {{ \App\Enums\RequestStatus::pendingForStep($manpowerRequest->current_approval_step)->label() }}.
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- ── Main: request info ───────────────────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="md" class="mb-4">Informasi Kebutuhan</flux:heading>

                <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2 text-sm">
                    <div>
                        <dt class="text-zinc-500">Posisi</dt>
                        <dd class="font-medium">{{ $manpowerRequest->position_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Kategori</dt>
                        <dd class="font-medium">{{ $manpowerRequest->job_category->label() }}</dd>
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
                        <dt class="text-zinc-500">Divisi</dt>
                        <dd class="font-medium">{{ $manpowerRequest->division?->name }}</dd>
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
        <div class="space-y-5">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="md" class="mb-4">Riwayat Approval</flux:heading>
                <x-approval-timeline :records="$manpowerRequest->approvalRecords" :request="$manpowerRequest" />
            </div>

            @if($manpowerRequest->status === \App\Enums\RequestStatus::Rejected && $manpowerRequest->rejection_reason)
                <div class="rounded-xl border border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/30 p-4 text-sm">
                    <div class="font-medium text-red-800 dark:text-red-200 mb-1">Alasan Penolakan</div>
                    <p class="text-red-700 dark:text-red-300">{{ $manpowerRequest->rejection_reason }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Cancel modal --}}
    <flux:modal wire:model="showCancelModal" class="max-w-sm">
        <div class="p-1">
            <flux:heading class="mb-2">Batalkan Pengajuan?</flux:heading>
            <flux:text class="mb-4">Pengajuan akan dibatalkan dan tidak dapat diproses lagi.</flux:text>
            <flux:textarea wire:model="cancelReason" label="Alasan Pembatalan (opsional)" rows="2" class="mb-4" />
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showCancelModal', false)">Tidak</flux:button>
                <flux:button variant="danger" wire:click="cancel" wire:loading.attr="disabled">
                    Ya, Batalkan
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>
