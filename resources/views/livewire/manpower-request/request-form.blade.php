<div>
    <x-page-header
        :title="$requestId ? 'Edit Pengajuan' : 'Buat Pengajuan Kebutuhan SDM'"
        :description="$requestId ? 'Perbarui data pengajuan. Hanya dapat diedit saat Draft atau Revision Required.' : 'Lengkapi formulir pengajuan. Data tersimpan sebagai draft terlebih dahulu.'"
        :breadcrumbs="[
            ['label' => 'Pengajuan', 'href' => route('requests.index')],
            ['label' => $requestId ? 'Edit' : 'Buat Baru'],
        ]"
    />

    <form wire:submit="save" class="space-y-5">
        {{-- Section 1: Identitas Pengajuan --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4 flex items-center gap-2">
                <span class="flex size-6 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">1</span>
                Identitas Pengajuan
            </h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <flux:input wire:model="title" label="Judul Pengajuan" required
                        placeholder="Contoh: Penambahan Dosen Bidang Data Science 2026" />
                </div>
                <flux:select wire:model="divisionId" label="Divisi Pemohon" required>
                    <flux:select.option value="">— Pilih Divisi —</flux:select.option>
                    @foreach($this->divisions as $d)
                        <flux:select.option value="{{ $d->id }}">{{ $d->name }} ({{ $d->code }})</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="targetStartDate" type="date" label="Target Mulai Bekerja (opsional)" />
            </div>
        </div>

        {{-- Section 2: Informasi Posisi --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4 flex items-center gap-2">
                <span class="flex size-6 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">2</span>
                Informasi Posisi
            </h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="positionName" label="Nama Posisi" required placeholder="Contoh: Dosen Teknik Informatika" />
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
                <flux:input wire:model="workLocation" label="Lokasi Kerja (opsional)" placeholder="Contoh: Kampus Utama, Gedung A" />
            </div>
        </div>

        {{-- Section 3: Detail Kebutuhan --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4 flex items-center gap-2">
                <span class="flex size-6 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">3</span>
                Detail Kebutuhan
            </h3>
            <div class="space-y-4">
                <flux:textarea wire:model="reason" label="Alasan Kebutuhan (min. 20 karakter)" rows="3" required
                    placeholder="Jelaskan alasan mengapa divisi membutuhkan tambahan tenaga kerja…" />
                <flux:textarea wire:model="jobDescription" label="Deskripsi Pekerjaan (opsional)" rows="3"
                    placeholder="Uraian tugas dan tanggung jawab posisi…" />
            </div>
        </div>

        {{-- Section 4: Kualifikasi --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4 flex items-center gap-2">
                <span class="flex size-6 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">4</span>
                Kualifikasi
            </h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <flux:select wire:model="requiredEducationLevel" label="Tingkat Pendidikan Minimal">
                    <flux:select.option value="">— Tidak ditentukan —</flux:select.option>
                    @foreach($this->educationLevels as $l)
                        <flux:select.option value="{{ $l['value'] }}">{{ $l['label'] }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="requiredExperienceYears" type="number" label="Pengalaman Minimal (tahun)" min="0" max="50" />
            </div>
            <div class="mt-4">
                <flux:textarea wire:model="requiredSkills" label="Keterampilan Wajib (opsional)" rows="2"
                    placeholder="Contoh: Python, komunikasi baik, berpengalaman mengajar…" />
            </div>
        </div>

        {{-- Section 5: Persyaratan Dinamis --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-[#243447] flex items-center gap-2">
                    <span class="flex size-6 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">5</span>
                    Persyaratan Tambahan
                </h3>
                <button type="button" wire:click="addRequirement"
                    class="flex items-center gap-1.5 rounded-lg border border-[#a9cde9] bg-[#eaf3f9] px-3 py-1.5 text-xs font-medium text-[#2878a8] hover:bg-[#d4e6f5] transition-colors">
                    <flux:icon name="plus" class="size-3.5" />
                    Tambah Persyaratan
                </button>
            </div>

            <p class="text-xs text-[#66758a] mb-4">
                Persyaratan <span class="font-semibold text-red-600">wajib</span> harus dipenuhi kandidat.
                Persyaratan <span class="font-semibold text-[#2878a8]">tambahan</span> bersifat nilai plus.
            </p>

            <div class="space-y-3">
                @forelse($requirements as $index => $req)
                    <div class="flex items-start gap-3 rounded-lg border border-[#e5eaf0] bg-[#f6f8fb] p-3">
                        <div class="flex-1 grid gap-3 sm:grid-cols-[180px,1fr]">
                            <flux:select wire:model="requirements.{{ $index }}.type">
                                @foreach($this->requirementTypes as $t)
                                    <flux:select.option value="{{ $t['value'] }}">{{ $t['label'] }}</flux:select.option>
                                @endforeach
                            </flux:select>
                            <flux:input wire:model="requirements.{{ $index }}.description" placeholder="Deskripsi persyaratan…" />
                        </div>
                        <div class="flex items-center gap-3 mt-1 shrink-0">
                            <label class="flex items-center gap-1.5 text-xs text-[#66758a] cursor-pointer whitespace-nowrap">
                                <input type="checkbox" wire:model="requirements.{{ $index }}.is_mandatory"
                                    class="size-3.5 rounded border-[#d4d4d4] text-red-600" />
                                Wajib
                            </label>
                            <button type="button" wire:click="removeRequirement({{ $index }})"
                                class="rounded-lg p-1 text-[#94a3b8] hover:bg-red-50 hover:text-red-500 transition-colors">
                                <flux:icon name="x-mark" class="size-4" />
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="rounded-lg border border-dashed border-[#d4d4d4] bg-[#f6f8fb] py-6 text-center">
                        <p class="text-xs text-[#94a3b8]">Belum ada persyaratan. Klik "Tambah Persyaratan" untuk menambahkan.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Section 6: Estimasi Anggaran --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4 flex items-center gap-2">
                <span class="flex size-6 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">6</span>
                Estimasi Anggaran (opsional)
            </h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:input wire:model="estimatedSalary" type="number" step="0.01" label="Estimasi Gaji per Orang" placeholder="0" />
                    <p class="mt-1 text-xs text-[#94a3b8]">Total anggaran akan dihitung otomatis (gaji × jumlah)</p>
                </div>
                <flux:input wire:model="estimatedBudget" type="number" step="0.01" label="Estimasi Total Anggaran" placeholder="Otomatis" />
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-wrap justify-end gap-3 pb-6">
            <flux:button variant="ghost" :href="route('requests.index')" wire:navigate type="button">Batal</flux:button>
            <flux:button variant="primary" type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">{{ $requestId ? 'Simpan Perubahan' : 'Simpan sebagai Draft' }}</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </flux:button>
        </div>
    </form>
</div>
