<div>
    <x-page-header
        :title="$candidate->full_name"
        :description="$candidate->email.($candidate->phone ? ' · '.$candidate->phone : '')"
        :breadcrumbs="[
            ['label' => 'Kandidat', 'href' => route('candidates.index')],
            ['label' => $candidate->full_name],
        ]"
    >
        <div class="flex gap-2">
            @can('update', $candidate)
                <flux:button icon="pencil" size="sm" :href="route('candidates.edit', $candidate)" wire:navigate>Edit</flux:button>
            @endcan
            @can('archive', $candidate)
                <flux:button icon="archive-box" variant="danger" size="sm" wire:click="confirmArchive">Arsipkan</flux:button>
            @endcan
        </div>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Left column: Profile + Applications + Documents --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Profile --}}
            <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                <h3 class="text-sm font-semibold text-[#243447] mb-4">Profil</h3>
                <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2 text-sm">
                    @foreach([
                        ['Pendidikan Terakhir', $candidate->last_education?->label() ?? '—'],
                        ['Institusi', $candidate->education_institution ?? '—'],
                        ['Program Studi', $candidate->education_major ?? '—'],
                        ['Tahun Lulus', $candidate->graduation_year ?? '—'],
                        ['IPK', $candidate->gpa ?? '—'],
                        ['Pengalaman', $candidate->years_of_experience !== null ? $candidate->years_of_experience.' tahun' : '—'],
                        ['Status Kerja', $candidate->current_employment_status ? ucfirst($candidate->current_employment_status) : '—'],
                        ['Alamat', $candidate->address ?? '—'],
                    ] as [$label, $value])
                        <div>
                            <dt class="text-xs text-[#94a3b8] font-medium">{{ $label }}</dt>
                            <dd class="mt-0.5 font-medium text-[#243447]">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
                @if($candidate->experience_summary)
                    <div class="mt-4 pt-4 border-t border-[#f6f8fb]">
                        <p class="text-xs text-[#94a3b8] font-medium mb-1">Ringkasan Pengalaman</p>
                        <p class="text-sm text-[#243447] leading-relaxed whitespace-pre-line">{{ $candidate->experience_summary }}</p>
                    </div>
                @endif
                @if($candidate->skills)
                    <div class="mt-4 pt-4 border-t border-[#f6f8fb]">
                        <p class="text-xs text-[#94a3b8] font-medium mb-1">Keahlian</p>
                        <p class="text-sm text-[#243447] leading-relaxed whitespace-pre-line">{{ $candidate->skills }}</p>
                    </div>
                @endif
                @if($candidate->notes)
                    <div class="mt-4 pt-4 border-t border-[#f6f8fb]">
                        <p class="text-xs text-[#94a3b8] font-medium mb-1">Catatan SDM</p>
                        <p class="text-sm text-[#243447] leading-relaxed whitespace-pre-line">{{ $candidate->notes }}</p>
                    </div>
                @endif
            </div>

            {{-- Applications --}}
            <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-[#243447]">
                        Lamaran
                        <span class="ml-1.5 rounded-full bg-[#eaf3f9] px-2.5 py-0.5 text-xs font-bold text-[#1d5f91]">{{ $candidate->applications->count() }}</span>
                    </h3>
                </div>

                {{-- Apply to vacancy --}}
                <div class="mb-4 flex gap-2 p-3 rounded-lg bg-[#f6f8fb] border border-[#e5eaf0]">
                    <flux:select wire:model="applyVacancyId" class="flex-1">
                        <flux:select.option value="">— Daftarkan ke Lowongan —</flux:select.option>
                        @foreach($this->openVacancies as $v)
                            <flux:select.option value="{{ $v->id }}">{{ $v->vacancy_number }} — {{ Str::limit($v->title, 30) }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:button icon="plus" size="sm" wire:click="applyToVacancy" wire:loading.attr="disabled">Daftarkan</flux:button>
                </div>

                <div class="space-y-3">
                    @forelse($candidate->applications as $application)
                        <div class="rounded-lg border border-[#e5eaf0] bg-[#f6f8fb] p-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-[#243447]">{{ $application->vacancy?->vacancy_number }} — {{ $application->vacancy?->title }}</p>
                                    <p class="text-xs text-[#66758a]">Melamar: {{ $application->applied_at->format('d M Y, H:i') }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <x-status-badge :status="$application->status" />
                                    @can('changeStatus', $application)
                                        <button wire:click="openStatusModal({{ $application->id }})"
                                            class="rounded-lg p-1 text-[#66758a] hover:bg-white hover:text-[#2878a8] transition-colors">
                                            <flux:icon name="arrow-path" class="size-4" />
                                        </button>
                                    @endcan
                                </div>
                            </div>
                            {{-- Status history mini timeline --}}
                            @if($application->statusHistories->isNotEmpty())
                                <div class="mt-3 border-t border-zinc-200 pt-3 space-y-1">
                                    @foreach($application->statusHistories->take(3) as $history)
                                        <div class="flex items-center gap-2 text-xs text-[#66758a]">
                                            <span class="font-semibold text-[#243447]">{{ $history->to_status }}</span>
                                            <span class="text-[#94a3b8]">·</span>
                                            <span>{{ $history->changer?->name }}</span>
                                            <span class="text-[#94a3b8]">·</span>
                                            <span>{{ $history->changed_at->format('d M Y, H:i') }}</span>
                                            @if($history->reason)
                                                <span class="text-[#94a3b8]">·</span>
                                                <span class="italic">{{ Str::limit($history->reason, 40) }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-[#d4d4d4] py-6 text-center">
                            <p class="text-xs text-[#94a3b8]">Belum ada lamaran. Daftarkan ke lowongan di atas.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Documents --}}
            <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                <h3 class="text-sm font-semibold text-[#243447] mb-4">Dokumen</h3>

                {{-- Upload form --}}
                <form wire:submit="uploadDocument" class="mb-4 p-3 rounded-lg bg-[#f6f8fb] border border-[#e5eaf0]">
                    <p class="text-xs font-medium text-[#66758a] mb-3">Unggah Dokumen Baru</p>
                    <div class="flex flex-wrap gap-2">
                        <flux:select wire:model="documentType" class="w-44">
                            @foreach($this->documentTypes as $t)
                                <flux:select.option value="{{ $t['value'] }}">{{ $t['label'] }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        <input type="file" wire:model="documentFile"
                            class="flex-1 min-w-0 rounded-lg border border-[#e5eaf0] bg-white px-3 py-2 text-xs text-[#66758a]
                                   file:mr-3 file:rounded-md file:border-0 file:bg-[#eaf3f9] file:px-2.5 file:py-1 file:text-xs file:font-medium file:text-[#2878a8]" />
                        <button type="submit"
                            class="rounded-lg bg-[#2878a8] px-4 py-2 text-xs font-semibold text-white hover:bg-[#1d5f91] transition-colors"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="uploadDocument">Unggah</span>
                            <span wire:loading wire:target="uploadDocument">Mengunggah…</span>
                        </button>
                    </div>
                    <p class="mt-1.5 text-[11px] text-[#94a3b8]">Maks 5 MB · Format: PDF, DOC, DOCX, JPG, PNG</p>
                </form>

                <div class="space-y-2">
                    @forelse($candidate->documents as $document)
                        <div class="flex items-center justify-between gap-3 rounded-lg border border-[#e5eaf0] bg-white px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#eaf3f9]">
                                    <flux:icon name="document" class="size-4 text-[#2878a8]" />
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-[#243447] truncate">{{ $document->file_name }}</p>
                                    <p class="text-xs text-[#66758a]">{{ $document->document_type->label() }} · {{ $document->file_size_human }} · {{ $document->uploaded_at->format('d M Y') }}</p>
                                </div>
                            </div>
                            <div class="flex shrink-0 gap-1">
                                <a href="{{ route('documents.download', $document) }}"
                                   class="rounded-lg p-1.5 text-[#66758a] hover:bg-[#eaf3f9] hover:text-[#2878a8] transition-colors">
                                    <flux:icon name="arrow-down-tray" class="size-4" />
                                </a>
                                <button wire:click="deleteDocument({{ $document->id }})"
                                    class="rounded-lg p-1.5 text-[#66758a] hover:bg-red-50 hover:text-red-600 transition-colors">
                                    <flux:icon name="trash" class="size-4" />
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-[#d4d4d4] py-6 text-center">
                            <flux:icon name="document-arrow-up" class="size-7 text-[#d4d4d4] mx-auto mb-1" />
                            <p class="text-xs text-[#94a3b8]">Belum ada dokumen.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right sidebar: meta --}}
        <div class="space-y-5">
            <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
                <h3 class="text-sm font-semibold text-[#243447] mb-4">Ringkasan</h3>
                <dl class="space-y-2 text-sm">
                    @foreach([
                        ['Terdaftar', $candidate->registered_at->format('d M Y')],
                        ['Dibuat Oleh', $candidate->creator?->name ?? '—'],
                        ['Jumlah Lamaran', $candidate->applications->count().' lamaran'],
                        ['Jumlah Dokumen', $candidate->documents->count().' file'],
                    ] as [$label, $value])
                        <div class="flex justify-between">
                            <dt class="text-xs text-[#94a3b8]">{{ $label }}</dt>
                            <dd class="text-xs font-medium text-[#243447]">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </div>

    {{-- Status change modal --}}
    <flux:modal wire:model="showStatusModal" class="max-w-md">
        <div class="p-1">
            <h3 class="text-sm font-semibold text-[#243447] mb-1">Ubah Status Lamaran</h3>
            <p class="text-xs text-[#66758a] mb-4">Hanya transisi yang valid ditampilkan. Perubahan tidak dapat dibatalkan pada status final.</p>
            @php($appKey = $statusApplicationId)
            <flux:select wire:model="newStatus" label="Status Baru">
                <flux:select.option value="">— Pilih Status —</flux:select.option>
                @foreach($this->allowedTransitions[$appKey] ?? [] as $transition)
                    <flux:select.option value="{{ $transition['value'] }}">{{ $transition['label'] }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:textarea wire:model="statusReason" label="Alasan / Catatan (opsional)" rows="2" class="mt-4" />
            <div class="mt-5 flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showStatusModal', false)">Batal</flux:button>
                <flux:button variant="primary" wire:click="changeStatus" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="changeStatus">Simpan Status</span>
                    <span wire:loading wire:target="changeStatus">Menyimpan…</span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Archive modal --}}
    <flux:modal wire:model="showArchiveModal" class="max-w-sm">
        <div class="p-1">
            <div class="flex items-center gap-3 mb-4">
                <div class="flex size-10 items-center justify-center rounded-full bg-orange-100">
                    <flux:icon name="archive-box" class="size-5 text-orange-600" />
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#243447]">Arsipkan Kandidat?</h3>
                    <p class="text-xs text-[#66758a]">Data tetap tersimpan dan dapat dipulihkan.</p>
                </div>
            </div>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showArchiveModal', false)">Batal</flux:button>
                <flux:button variant="danger" wire:click="archive">Ya, Arsipkan</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
