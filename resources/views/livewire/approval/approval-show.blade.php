<div>
    <x-page-header
        :title="$manpowerRequest->title"
        :breadcrumbs="[
            ['label' => 'Approval Inbox', 'href' => route('approvals.index')],
            ['label' => $manpowerRequest->request_number],
        ]"
    >
        @can('decide', $manpowerRequest)
            <div class="flex flex-wrap gap-2">
                <flux:button icon="check" variant="primary" size="sm" wire:click="openDecision('approved')">
                    Setujui
                </flux:button>
                <flux:button icon="arrow-path" size="sm" wire:click="openDecision('revision_required')">
                    Minta Revisi
                </flux:button>
                <flux:button icon="x-mark" variant="danger" size="sm" wire:click="openDecision('rejected')">
                    Tolak
                </flux:button>
            </div>
        @endcan
    </x-page-header>

    {{-- Status + meta --}}
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <x-status-badge :status="$manpowerRequest->status" size="md" />
        <span class="text-sm text-[#66758a]">
            {{ $manpowerRequest->request_number }} ·
            {{ $manpowerRequest->division?->name }} ·
            diajukan oleh {{ $manpowerRequest->requester?->name }}
        </span>
    </div>

    {{-- Approval progress bar --}}
    <div class="mb-6 rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
        <h3 class="text-xs font-semibold uppercase tracking-wider text-[#66758a] mb-4">Tahapan Approval</h3>
        <div class="flex items-center gap-2">
            @php
                $steps = [
                    ['label' => 'Pengajuan', 'status' => 'done'],
                    ['label' => 'SDM', 'step' => 1],
                    ['label' => 'Finance', 'step' => 2],
                    ['label' => 'Pimpinan', 'step' => 3],
                    ['label' => 'Selesai', 'final' => true],
                ];
                $currentStep = $manpowerRequest->current_approval_step;
                $requestStatus = $manpowerRequest->status;
            @endphp
            @foreach($steps as $i => $step)
                @php
                    $isDone = isset($step['status']) || (isset($step['step']) && $currentStep > $step['step']) || $requestStatus === \App\Enums\RequestStatus::FullyApproved;
                    $isCurrent = isset($step['step']) && $currentStep === $step['step'] && $requestStatus !== \App\Enums\RequestStatus::FullyApproved;
                    $isRejected = $requestStatus === \App\Enums\RequestStatus::Rejected;
                @endphp
                <div class="flex items-center {{ $i > 0 ? 'flex-1' : '' }}">
                    @if($i > 0)
                        <div class="h-0.5 flex-1 {{ $isDone || $isCurrent ? 'bg-[#2878a8]' : 'bg-[#e5eaf0]' }}"></div>
                    @endif
                    <div class="flex flex-col items-center gap-1">
                        <div class="flex size-8 items-center justify-center rounded-full text-xs font-bold
                            {{ $isDone ? 'bg-[#123b68] text-white' : ($isCurrent ? 'bg-[#2878a8] text-white ring-4 ring-[#eaf3f9]' : ($isRejected && isset($step['step']) && $currentStep === $step['step'] ? 'bg-red-500 text-white' : 'bg-[#f6f8fb] text-[#94a3b8] border border-[#e5eaf0]')) }}">
                            @if($isDone && !isset($step['final']))
                                <flux:icon name="check" class="size-4" />
                            @elseif($isCurrent)
                                {{ $i }}
                            @elseif(isset($step['final']) && $requestStatus === \App\Enums\RequestStatus::FullyApproved)
                                <flux:icon name="check-badge" class="size-4" />
                            @else
                                {{ $i }}
                            @endif
                        </div>
                        <span class="text-[10px] font-medium text-[#66758a] whitespace-nowrap">{{ $step['label'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Main info --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                <h3 class="text-sm font-semibold text-[#243447] mb-4">Detail Pengajuan</h3>
                <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2 text-sm">
                    @foreach([
                        ['Posisi', $manpowerRequest->position_name.' ('.$manpowerRequest->job_category?->label().')'],
                        ['Jenis Kerja', $manpowerRequest->employment_type?->label()],
                        ['Jumlah', $manpowerRequest->quantity.' orang'],
                        ['Lokasi', $manpowerRequest->work_location ?? '—'],
                        ['Pendidikan Min.', $manpowerRequest->required_education_level?->label() ?? '—'],
                        ['Pengalaman Min.', $manpowerRequest->required_experience_years !== null ? $manpowerRequest->required_experience_years.' tahun' : '—'],
                        ['Est. Gaji/Orang', $manpowerRequest->estimated_salary ? 'Rp '.number_format((float)$manpowerRequest->estimated_salary, 0, ',', '.') : '—'],
                        ['Est. Total Anggaran', $manpowerRequest->estimated_budget ? 'Rp '.number_format((float)$manpowerRequest->estimated_budget, 0, ',', '.') : '—'],
                        ['Disubmit', $manpowerRequest->submitted_at?->format('d M Y, H:i') ?? '—'],
                    ] as [$label, $value])
                        <div>
                            <dt class="text-xs text-[#94a3b8] font-medium">{{ $label }}</dt>
                            <dd class="mt-0.5 font-medium text-[#243447]">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
                @if($manpowerRequest->reason)
                    <div class="mt-4 pt-4 border-t border-[#f6f8fb]">
                        <p class="text-xs text-[#94a3b8] font-medium mb-1">Alasan Kebutuhan</p>
                        <p class="text-sm text-[#243447] leading-relaxed whitespace-pre-line">{{ $manpowerRequest->reason }}</p>
                    </div>
                @endif
            </div>

            @if($manpowerRequest->requirements->isNotEmpty())
                <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                    <h3 class="text-sm font-semibold text-[#243447] mb-3">Persyaratan</h3>
                    <div class="space-y-2">
                        @foreach($manpowerRequest->requirements as $req)
                            <div class="flex items-start gap-2 text-sm">
                                <flux:icon :name="$req->is_mandatory ? 'check-circle' : 'plus-circle'"
                                    class="size-4 shrink-0 mt-0.5 {{ $req->is_mandatory ? 'text-red-500' : 'text-[#2878a8]' }}" />
                                <div>
                                    <span class="text-[#243447]">{{ $req->description }}</span>
                                    <span class="ml-1.5 text-xs text-[#94a3b8]">{{ $req->requirement_type->label() }}</span>
                                    @if($req->is_mandatory)
                                        <span class="ml-1.5 text-[10px] font-semibold text-red-600 uppercase">wajib</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar: timeline --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4">Riwayat Keputusan</h3>
            <x-approval-timeline :records="$manpowerRequest->approvalRecords" :request="$manpowerRequest" />
        </div>
    </div>

    {{-- Decision Modal --}}
    <flux:modal wire:model="showDecisionModal" class="max-w-md">
        <div class="p-1">
            <div class="flex items-center gap-3 mb-4">
                <div class="flex size-10 items-center justify-center rounded-full
                    {{ $decision === 'approved' ? 'bg-emerald-100' : ($decision === 'rejected' ? 'bg-red-100' : 'bg-orange-100') }}">
                    <flux:icon :name="$decision === 'approved' ? 'check' : ($decision === 'rejected' ? 'x-mark' : 'arrow-path')"
                        class="size-5 {{ $decision === 'approved' ? 'text-emerald-600' : ($decision === 'rejected' ? 'text-red-600' : 'text-orange-600') }}" />
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#243447]">
                        @if($decision === 'approved') Setujui Pengajuan
                        @elseif($decision === 'rejected') Tolak Pengajuan
                        @else Minta Revisi
                        @endif
                    </h3>
                    <p class="text-xs text-[#66758a]">
                        @if($decision === 'approved') Pengajuan akan diteruskan ke tahap berikutnya.
                        @elseif($decision === 'rejected') Penolakan menghentikan proses. Catatan wajib diisi.
                        @else Pengajuan dikembalikan ke pemohon. Catatan wajib diisi.
                        @endif
                    </p>
                </div>
            </div>

            <flux:textarea wire:model="notes"
                :label="$decision === 'approved' ? 'Catatan (opsional)' : 'Catatan (wajib)'"
                rows="4"
                :placeholder="$decision === 'approved' ? 'Catatan tambahan untuk pemohon…' : 'Jelaskan alasan atau bagian yang perlu diperbaiki…'" />

            <div class="mt-5 flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showDecisionModal', false)">Batal</flux:button>
                <flux:button
                    :variant="$decision === 'rejected' ? 'danger' : 'primary'"
                    wire:click="submitDecision" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submitDecision">
                        @if($decision === 'approved') Setujui
                        @elseif($decision === 'rejected') Tolak Pengajuan
                        @else Minta Revisi
                        @endif
                    </span>
                    <span wire:loading wire:target="submitDecision">Menyimpan…</span>
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>
