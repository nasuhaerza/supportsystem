<div>
    <div class="mb-6">
        <flux:heading size="xl">{{ $requestId ? 'Edit Pengajuan' : 'Buat Pengajuan Kebutuhan SDM' }}</flux:heading>
        <flux:subheading>
            {{ $requestId ? 'Perbarui data pengajuan. Pengajuan hanya dapat diedit saat Draft atau Revision Required.' : 'Lengkapi formulir pengajuan kebutuhan tenaga kerja. Data akan disimpan sebagai draft.' }}
        </flux:subheading>
    </div>

    <form wire:submit="save">
        {{-- ── Identity ─────────────────────────────────────────────────── --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 mb-5">
            <flux:heading size="md" class="mb-4">Identitas Pengajuan</flux:heading>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <flux:input wire:model="title" label="Judul Pengajuan" required
                        placeholder="Contoh: Penambahan Dosen Bidang Data Science 2026" />
                </div>

                <flux:select wire:model="divisionId" label="Divisi" required>
                    <flux:select.option value="">— Pilih Divisi —</flux:select.option>
                    @foreach($this->divisions as $d)
                        <flux:select.option value="{{ $d->id }}">{{ $d->name }} ({{ $d->code }})</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:input wire:model="targetStartDate" type="date" label="Tanggal Kebutuhan Mulai (opsional)" />

                <flux:input wire:model="positionName" label="Nama Posisi" required
                    placeholder="Contoh: Dosen Teknik Informatika" />

                <flux:select wire:model="jobCategory" label="Kategori Pekerjaan" required>
                    @foreach($this->jobCategories as $c)
                        <flux:select.option value="{{ $c['value'] }}">{{ $c['label'] }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="employmentType" label="Jenis Hubungan Kerja" required>
                    @foreach($this->employmentTypes as $t)
                        <flux:select.option value="{{ $t['value'] }}">{{ $t['label'] }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:input wire:model="quantity" type="number" label="Jumlah Tenaga Kerja" min="1" max="100" required />
                <flux:input wire:model="workLocation" label="Lokasi Kerja (opsional)"
                    placeholder="Contoh: Kampus Utama, Gedung A" />
            </div>
        </div>

        {{-- ── Requirement Details ───────────────────────────────────────── --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 mb-5">
            <flux:heading size="md" class="mb-4">Detail Kebutuhan</flux:heading>

            <div class="space-y-4">
                <flux:textarea wire:model="reason" label="Alasan Kebutuhan (min. 20 karakter)" rows="3" required
                    placeholder="Jelaskan alasan mengapa divisi membutuhkan tenaga kerja tambahan…" />

                <flux:textarea wire:model="jobDescription" label="Deskripsi Pekerjaan (opsional)" rows="3"
                    placeholder="Uraian tugas dan tanggung jawab posisi…" />

                <div class="grid gap-4 sm:grid-cols-2">
                    <flux:select wire:model="requiredEducationLevel" label="Tingkat Pendidikan Minimal (opsional)">
                        <flux:select.option value="">— Tidak ditentukan —</flux:select.option>
                        @foreach($this->educationLevels as $l)
                            <flux:select.option value="{{ $l['value'] }}">{{ $l['label'] }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:input wire:model="requiredExperienceYears" type="number" label="Pengalaman Minimal (tahun, opsional)" min="0" max="50" />
                </div>

                <flux:textarea wire:model="requiredSkills" label="Keterampilan Wajib (opsional)" rows="2"
                    placeholder="Contoh: Menguasai Python, TensorFlow, komunikasi baik…" />
            </div>
        </div>

        {{-- ── Budget ────────────────────────────────────────────────────── --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 mb-5">
            <flux:heading size="md" class="mb-4">Estimasi Anggaran</flux:heading>

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="estimatedSalary" type="number" step="0.01" label="Estimasi Gaji per Orang (opsional)"
                    placeholder="0.00" />

                <flux:input wire:model="estimatedBudget" type="number" step="0.01" label="Estimasi Total Anggaran (opsional)"
                    placeholder="Otomatis: gaji × jumlah" />
            </div>
        </div>

        {{-- ── Requirements (dynamic) ──────────────────────────────────────── --}}
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 mb-5">
            <div class="flex items-center justify-between mb-4">
                <flux:heading size="md">Persyaratan</flux:heading>
                <flux:button size="sm" icon="plus" wire:click="addRequirement" type="button">
                    Tambah Persyaratan
                </flux:button>
            </div>

            <div class="text-xs text-zinc-500 mb-4">
                Persyaratan <strong>wajib</strong> harus dipenuhi kandidat untuk lolos seleksi administratif.
                Persyaratan <strong>tambahan</strong> bersifat nilai plus dan tidak menggugurkan kandidat.
            </div>

            <div class="space-y-3">
                @forelse($requirements as $index => $req)
                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-3">
                        <div class="flex items-start gap-3">
                            <flux:select wire:model="requirements.{{ $index }}.type" class="w-40" placeholder="Jenis">
                                @foreach($this->requirementTypes as $t)
                                    <flux:select.option value="{{ $t['value'] }}">{{ $t['label'] }}</flux:select.option>
                                @endforeach
                            </flux:select>

                            <flux:input wire:model="requirements.{{ $index }}.description"
                                class="flex-1" placeholder="Deskripsi persyaratan…" />

                            <flux:button icon="trash" variant="ghost" size="sm"
                                class="text-red-500" type="button"
                                wire:click="removeRequirement({{ $index }})" />
                        </div>

                        <div class="mt-2">
                            <flux:checkbox wire:model="requirements.{{ $index }}.is_mandatory"
                                label="Persyaratan wajib (knockout)" value="{{ true }}" />
                        </div>
                    </div>
                @empty
                    <div class="text-sm text-zinc-400 py-4 text-center border border-dashed border-zinc-300 dark:border-zinc-600 rounded-lg">
                        Belum ada persyaratan. Klik "Tambah Persyaratan" untuk menambahkan.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ── Actions ────────────────────────────────────────────────────── --}}
        <div class="flex justify-end gap-3">
            <flux:button variant="ghost" :href="route('requests.index')" wire:navigate type="button">
                Batal
            </flux:button>
            <flux:button variant="primary" type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">
                    {{ $requestId ? 'Simpan Perubahan' : 'Simpan sebagai Draft' }}
                </span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </flux:button>
        </div>
    </form>
</div>
