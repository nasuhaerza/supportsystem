<div>
    <div class="mb-4 text-sm text-zinc-500">
        <flux:link :href="route('candidates.index')" wire:navigate>Kandidat</flux:link>
        <span class="mx-1">/</span>
        <span class="text-zinc-900 dark:text-zinc-100">{{ $candidate->full_name }}</span>
    </div>

    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <flux:heading size="xl">{{ $candidate->full_name }}</flux:heading>
            <flux:subheading>
                {{ $candidate->email }} @if($candidate->phone) · {{ $candidate->phone }} @endif
                · Terdaftar {{ $candidate->registered_at->format('d M Y') }}
            </flux:subheading>
        </div>
        <div class="flex flex-wrap gap-2">
            @can('update', $candidate)
                <flux:button icon="pencil" :href="route('candidates.edit', $candidate)" wire:navigate>Edit</flux:button>
            @endcan
            @can('archive', $candidate)
                <flux:button icon="archive" variant="danger" wire:click="confirmArchive">Arsipkan</flux:button>
            @endcan
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-5">
            {{-- Profile --}}
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="md" class="mb-4">Profil</flux:heading>
                <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2 text-sm">
                    <div><dt class="text-zinc-500">Pendidikan Terakhir</dt><dd class="font-medium">{{ $candidate->last_education?->label() ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Institusi</dt><dd class="font-medium">{{ $candidate->education_institution ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Program Studi</dt><dd class="font-medium">{{ $candidate->education_major ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Tahun Lulus</dt><dd class="font-medium">{{ $candidate->graduation_year ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">IPK</dt><dd class="font-medium">{{ $candidate->gpa ?? '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Pengalaman</dt><dd class="font-medium">{{ $candidate->years_of_experience !== null ? $candidate->years_of_experience.' tahun' : '—' }}</dd></div>
                    <div><dt class="text-zinc-500">Status Kerja</dt><dd class="font-medium">{{ ucfirst($candidate->current_employment_status ?? '—') }}</dd></div>
                    <div><dt class="text-zinc-500">Alamat</dt><dd class="font-medium">{{ $candidate->address ?? '—' }}</dd></div>
                </dl>

                @if($candidate->experience_summary)
                    <div class="mt-4"><dt class="text-zinc-500 text-sm">Ringkasan Pengalaman</dt>
                        <p class="mt-1 text-sm whitespace-pre-line">{{ $candidate->experience_summary }}</p></div>
                @endif
                @if($candidate->skills)
                    <div class="mt-4"><dt class="text-zinc-500 text-sm">Keahlian</dt>
                        <p class="mt-1 text-sm whitespace-pre-line">{{ $candidate->skills }}</p></div>
                @endif
                @if($candidate->notes)
                    <div class="mt-4"><dt class="text-zinc-500 text-sm">Catatan SDM</dt>
                        <p class="mt-1 text-sm whitespace-pre-line">{{ $candidate->notes }}</p></div>
                @endif
            </div>

            {{-- Applications --}}
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="md" class="mb-4">Lamaran ({{ $candidate->applications->count() }})</flux:heading>

                {{-- Apply to new vacancy --}}
                <div class="mb-4 flex gap-2">
                    <flux:select wire:model="applyVacancyId" class="flex-1" placeholder="Pilih lowongan">
                        <flux:select.option value="">— Pilih Lowongan —</flux:select.option>
                        @foreach($this->openVacancies as $v)
                            <flux:select.option value="{{ $v->id }}">{{ $v->vacancy_number }} — {{ $v->title }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:button icon="plus" wire:click="applyToVacancy" wire:loading.attr="disabled">
                        Daftarkan
                    </flux:button>
                </div>

                <div class="space-y-4">
                    @forelse($candidate->applications as $application)
                        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="font-medium text-sm">
                                        {{ $application->vacancy?->vacancy_number }} — {{ $application->vacancy?->title }}
                                    </div>
                                    <div class="text-xs text-zinc-500">Melamar: {{ $application->applied_at->format('d M Y, H:i') }}</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center rounded-full bg-zinc-100 dark:bg-zinc-700 px-2.5 py-0.5 text-xs font-medium">
                                        {{ $application->status->label() }}
                                    </span>
                                    @can('changeStatus', $application)
                                        <flux:button size="xs" variant="ghost" icon="arrow-path"
                                            wire:click="openStatusModal({{ $application->id }})" />
                                    @endcan
                                </div>
                            </div>

                            {{-- Status history for this application --}}
                            @if($application->statusHistories->isNotEmpty())
                                <div class="mt-3 border-t border-zinc-100 dark:border-zinc-800 pt-3 space-y-1">
                                    @foreach($application->statusHistories as $history)
                                        <div class="text-xs text-zinc-500">
                                            <span class="font-medium text-zinc-700 dark:text-zinc-300">{{ $history->to_status }}</span>
                                            — {{ $history->changer?->name }} · {{ $history->changed_at->format('d M Y, H:i') }}
                                            @if($history->reason)
                                                · <em>{{ $history->reason }}</em>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-sm text-zinc-400 py-4 text-center border border-dashed border-zinc-300 dark:border-zinc-600 rounded-lg">
                            Belum ada lamaran.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Documents --}}
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="md" class="mb-4">Dokumen</flux:heading>

                {{-- Upload form --}}
                <form wire:submit="uploadDocument" class="mb-4">
                    <div class="flex gap-2">
                        <flux:select wire:model="documentType" class="w-48">
                            @foreach($this->documentTypes as $t)
                                <flux:select.option value="{{ $t['value'] }}">{{ $t['label'] }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        <input type="file" wire:model="documentFile"
                            class="flex-1 text-sm text-zinc-400 file:mr-3 file:rounded-lg file:border-0 file:bg-zinc-100 dark:file:bg-zinc-700 file:px-3 file:py-1.5 file:text-sm" />
                        <flux:button icon="arrow-up-tray" type="submit" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="uploadDocument">Unggah</span>
                            <span wire:loading wire:target="uploadDocument">Mengunggah…</span>
                        </flux:button>
                    </div>
                    <div class="text-xs text-zinc-400 mt-1">Max 5 MB. Format: PDF, DOC, DOCX, JPG, PNG.</div>
                </form>

                <div class="space-y-2">
                    @forelse($candidate->documents as $document)
                        <div class="flex items-center justify-between rounded-lg border border-zinc-200 dark:border-zinc-700 px-3 py-2">
                            <div class="flex items-center gap-3 min-w-0">
                                <flux:icon name="document" class="size-4 text-zinc-400 shrink-0" />
                                <div class="min-w-0">
                                    <div class="text-sm font-medium truncate">{{ $document->file_name }}</div>
                                    <div class="text-xs text-zinc-400">
                                        {{ $document->document_type->label() }} · {{ $document->file_size_human }}
                                        · {{ $document->uploaded_at->format('d M Y') }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-1">
                                <a href="{{ route('documents.download', $document) }}"
                                    class="inline-flex items-center rounded-md p-1.5 text-zinc-400 hover:text-zinc-600 hover:bg-zinc-100 dark:hover:bg-zinc-700">
                                    <flux:icon name="arrow-down-tray" class="size-4" />
                                </a>
                                <flux:button size="xs" variant="ghost" icon="trash"
                                    class="text-red-500" wire:click="deleteDocument({{ $document->id }})" />
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-zinc-400 py-4 text-center border border-dashed border-zinc-300 dark:border-zinc-600 rounded-lg">
                            Belum ada dokumen.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Status change modal --}}
    <flux:modal wire:model="showStatusModal" class="max-w-md">
        <div class="p-1">
            <flux:heading class="mb-1">Ubah Status Lamaran</flux:heading>
            <flux:subheading class="mb-4">Pilih status baru. Transisi yang tidak valid otomatis ditolak.</flux:subheading>

            @php($appKey = $statusApplicationId)
            <flux:select wire:model="newStatus" label="Status Baru">
                <flux:select.option value="">— Pilih Status —</flux:select.option>
                @foreach($this->allowedTransitions[$appKey] ?? [] as $transition)
                    <flux:select.option value="{{ $transition['value'] }}">{{ $transition['label'] }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:textarea wire:model="statusReason" label="Alasan / Catatan (opsional)" rows="2" class="mt-4" />

            <div class="mt-6 flex justify-end gap-3">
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
            <flux:heading class="mb-2">Arsipkan Kandidat?</flux:heading>
            <flux:text class="mb-4">
                Kandidat dan seluruh lamarannya akan disembunyikan (soft delete). Data tetap tersimpan dan dapat dipulihkan.
            </flux:text>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showArchiveModal', false)">Batal</flux:button>
                <flux:button variant="danger" wire:click="archive">Ya, Arsipkan</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
