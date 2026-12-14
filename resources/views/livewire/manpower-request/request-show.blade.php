<div>
    <x-page-header
        :title="$manpowerRequest->title"
        :breadcrumbs="[
            ['label' => 'Pengajuan', 'href' => route('requests.index')],
            ['label' => $manpowerRequest->request_number],
        ]"
    >
        <div class="flex flex-wrap gap-2">
            @can('update', $manpowerRequest)
                <flux:button icon="pencil" size="sm" :href="route('requests.edit', $manpowerRequest)" wire:navigate>Edit</flux:button>
            @endcan
            @if($manpowerRequest->status === \App\Enums\RequestStatus::Draft)
                @can('submit', $manpowerRequest)
                    <flux:button icon="paper-airplane" variant="primary" size="sm" wire:click="submit" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">Kirim ke SDM</span>
                        <span wire:loading wire:target="submit">Mengirim…</span>
                    </flux:button>
                @endcan
            @endif
            @if($manpowerRequest->status === \App\Enums\RequestStatus::RevisionRequired)
                @can('resubmit', $manpowerRequest)
                    <flux:button icon="arrow-path" variant="primary" size="sm" wire:click="resubmit">Kirim Ulang</flux:button>
                @endcan
            @endif
            @can('cancel', $manpowerRequest)
                <flux:button icon="x-mark" variant="danger" size="sm" wire:click="confirmCancel">Batalkan</flux:button>
            @endcan
        </div>
    </x-page-header>

    {{-- Status bar --}}
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <x-status-badge :status="$manpowerRequest->status" size="md" />
        <span class="text-sm text-[#66758a]">
            {{ $manpowerRequest->request_number }} ·
            {{ $manpowerRequest->created_at->format('d M Y, H:i') }}
            oleh {{ $manpowerRequest->requester?->name }}
        </span>
        @if($manpowerRequest->submitted_at)
            <span class="text-xs text-[#94a3b8]">
                Dikirim {{ $manpowerRequest->submitted_at->format('d M Y, H:i') }}
            </span>
        @endif
    </div>

    {{-- Revision notice --}}
    @if($manpowerRequest->status === \App\Enums\RequestStatus::RevisionRequired)
        <div class="mb-5 flex gap-3 rounded-xl border border-orange-200 bg-orange-50 px-4 py-3">
            <flux:icon name="exclamation-triangle" class="size-5 text-orange-500 shrink-0 mt-0.5" />
            <div>
                <p class="text-sm font-semibold text-orange-800">Pengajuan Memerlukan Revisi</p>
                <p class="text-xs text-orange-700 mt-0.5">
                    Perbaiki data dan klik "Kirim Ulang". Proses akan dilanjutkan dari tahap
                    {{ \App\Enums\RequestStatus::pendingForStep($manpowerRequest->current_approval_step)->label() }}.
                </p>
            </div>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Main content --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                <h3 class="text-sm font-semibold text-[#243447] mb-4">Informasi Kebutuhan</h3>
                <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2 text-sm">
                    @foreach([
                        ['Posisi', $manpowerRequest->position_name],
                        ['Kategori', $manpowerRequest->job_category?->label()],
                        ['Jenis Kerja', $manpowerRequest->employment_type?->label()],
                        ['Jumlah', $manpowerRequest->quantity.' orang'],
                        ['Divisi', $manpowerRequest->division?->name ?? '—'],
                        ['Lokasi', $manpowerRequest->work_location ?? '—'],
                        ['Pendidikan Min.', $manpowerRequest->required_education_level?->label() ?? '—'],
                        ['Pengalaman Min.', $manpowerRequest->required_experience_years !== null ? $manpowerRequest->required_experience_years.' tahun' : '—'],
                        ['Target Mulai', $manpowerRequest->target_start_date?->format('d M Y') ?? '—'],
                    ] as [$label, $value])
                        <div>
                            <dt class="text-xs text-[#94a3b8] font-medium">{{ $label }}</dt>
                            <dd class="mt-0.5 font-medium text-[#243447]">{{ $value }}</dd>
                        </div>
                    @endforeach
                    @if($manpowerRequest->estimated_salary || $manpowerRequest->estimated_budget)
                        <div>
                            <dt class="text-xs text-[#94a3b8] font-medium">Est. Gaji/Orang</dt>
                            <dd class="mt-0.5 font-medium text-[#243447]">{{ $manpowerRequest->estimated_salary ? 'Rp '.number_format((float)$manpowerRequest->estimated_salary, 0, ',', '.') : '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#94a3b8] font-medium">Est. Total Anggaran</dt>
                            <dd class="mt-0.5 font-medium text-[#243447]">{{ $manpowerRequest->estimated_budget ? 'Rp '.number_format((float)$manpowerRequest->estimated_budget, 0, ',', '.') : '—' }}</dd>
                        </div>
                    @endif
                </dl>
                @if($manpowerRequest->reason)
                    <div class="mt-4 pt-4 border-t border-[#f6f8fb]">
                        <p class="text-xs text-[#94a3b8] font-medium mb-1">Alasan Kebutuhan</p>
                        <p class="text-sm text-[#243447] leading-relaxed whitespace-pre-line">{{ $manpowerRequest->reason }}</p>
                    </div>
                @endif
                @if($manpowerRequest->job_description)
                    <div class="mt-4 pt-4 border-t border-[#f6f8fb]">
                        <p class="text-xs text-[#94a3b8] font-medium mb-1">Deskripsi Pekerjaan</p>
                        <p class="text-sm text-[#243447] leading-relaxed whitespace-pre-line">{{ $manpowerRequest->job_description }}</p>
                    </div>
                @endif
                @if($manpowerRequest->required_skills)
                    <div class="mt-4 pt-4 border-t border-[#f6f8fb]">
                        <p class="text-xs text-[#94a3b8] font-medium mb-1">Keterampilan Wajib</p>
                        <p class="text-sm text-[#243447] leading-relaxed whitespace-pre-line">{{ $manpowerRequest->required_skills }}</p>
                    </div>
                @endif
            </div>

            {{-- Requirements --}}
            @if($manpowerRequest->requirements->isNotEmpty())
                <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                    <h3 class="text-sm font-semibold text-[#243447] mb-4">Persyaratan</h3>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#66758a] mb-2">Wajib</p>
                            <div class="space-y-2">
                                @forelse($manpowerRequest->mandatoryRequirements as $req)
                                    <div class="flex gap-2 text-sm">
                                        <flux:icon name="check-circle" class="size-4 text-red-500 shrink-0 mt-0.5" />
                                        <div>
                                            <p class="text-[#243447]">{{ $req->description }}</p>
                                            <p class="text-xs text-[#94a3b8]">{{ $req->requirement_type->label() }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs text-[#94a3b8]">Tidak ada.</p>
                                @endforelse
                            </div>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#66758a] mb-2">Tambahan</p>
                            <div class="space-y-2">
                                @forelse($manpowerRequest->additionalRequirements as $req)
                                    <div class="flex gap-2 text-sm">
                                        <flux:icon name="plus-circle" class="size-4 text-[#2878a8] shrink-0 mt-0.5" />
                                        <div>
                                            <p class="text-[#243447]">{{ $req->description }}</p>
                                            <p class="text-xs text-[#94a3b8]">{{ $req->requirement_type->label() }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs text-[#94a3b8]">Tidak ada.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar: Approval Timeline --}}
        <div class="space-y-5">
            <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                <h3 class="text-sm font-semibold text-[#243447] mb-4">Riwayat Approval</h3>
                <x-approval-timeline :records="$manpowerRequest->approvalRecords" :request="$manpowerRequest" />
            </div>
            @if($manpowerRequest->status === \App\Enums\RequestStatus::FullyApproved)
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                    <div class="flex items-center gap-2 text-emerald-700">
                        <flux:icon name="check-badge" class="size-5" />
                        <span class="text-sm font-semibold">Siap untuk Rekrutmen</span>
                    </div>
                    <p class="mt-1 text-xs text-emerald-600">Pengajuan disetujui semua tahap. SDM dapat membuat lowongan.</p>
                    @if(auth()->user()->hasAnyRole(['sdm', 'admin']))
                        <a href="{{ route('vacancies.create', $manpowerRequest) }}" wire:navigate
                           class="mt-3 flex items-center gap-1.5 text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                            <flux:icon name="plus" class="size-3.5" />Buat Lowongan
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- Cancel Modal --}}
    <flux:modal wire:model="showCancelModal" class="max-w-sm">
        <div class="p-1">
            <h3 class="text-sm font-semibold text-[#243447] mb-2">Batalkan Pengajuan?</h3>
            <p class="text-sm text-[#66758a] mb-4">Pengajuan akan dibatalkan dan tidak dapat diproses kembali.</p>
            <flux:textarea wire:model="cancelReason" label="Alasan Pembatalan (opsional)" rows="2" class="mb-4" />
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showCancelModal', false)">Tidak</flux:button>
                <flux:button variant="danger" wire:click="cancel">Ya, Batalkan</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
