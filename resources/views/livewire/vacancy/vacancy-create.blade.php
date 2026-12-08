<div>
    <div class="mb-4 text-sm text-zinc-500">
        <flux:link :href="route('requests.show', $this->manpowerRequest)" wire:navigate>Pengajuan</flux:link>
        <span class="mx-1">/</span>
        <span class="text-zinc-900 dark:text-zinc-100">Buat Lowongan</span>
    </div>

    <div class="mb-6">
        <flux:heading size="xl">Buat Lowongan</flux:heading>
        <flux:subheading>
            Sumber: {{ $this->manpowerRequest->request_number }} —
            {{ $this->manpowerRequest->position_name }} ({{ $this->manpowerRequest->quantity }} orang)
        </flux:subheading>
    </div>

    <form wire:submit="save">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 mb-5">
            <flux:heading size="md" class="mb-4">Informasi Posisi</flux:heading>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <flux:input wire:model="title" label="Judul Lowongan" required />
                </div>
                <flux:input wire:model="positionName" label="Nama Posisi" required />
                <flux:select wire:model="jobCategory" label="Kategori Pekerjaan">
                    @foreach($this->jobCategories as $c)
                        <flux:select.option value="{{ $c['value'] }}">{{ $c['label'] }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:select wire:model="employmentType" label="Jenis Hubungan Kerja">
                    @foreach($this->employmentTypes as $t)
                        <flux:select.option value="{{ $t['value'] }}">{{ $t['label'] }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="quantity" type="number" label="Jumlah Kebutuhan" min="1" required />
                <flux:select wire:model="divisionId" label="Divisi">
                    <flux:select.option value="">— Pilih Divisi —</flux:select.option>
                    @foreach($this->divisions as $d)
                        <flux:select.option value="{{ $d->id }}">{{ $d->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="workLocation" label="Lokasi Kerja" />
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 mb-5">
            <flux:heading size="md" class="mb-4">Kualifikasi & Deskripsi</flux:heading>
            <div class="space-y-4">
                <flux:textarea wire:model="description" label="Deskripsi Pekerjaan" rows="3" />
                <flux:textarea wire:model="requirementsSummary" label="Ringkasan Persyaratan" rows="3" />
                <div class="grid gap-4 sm:grid-cols-2">
                    <flux:select wire:model="requiredEducationLevel" label="Pendidikan Minimal">
                        <flux:select.option value="">— Tidak ditentukan —</flux:select.option>
                        @foreach($this->educationLevels as $l)
                            <flux:select.option value="{{ $l['value'] }}">{{ $l['label'] }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:input wire:model="requiredExperienceYears" type="number" label="Pengalaman Minimal (tahun)" min="0" />
                </div>
                <flux:textarea wire:model="requiredSkills" label="Keahlian yang Dibutuhkan" rows="2" />
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 mb-5">
            <flux:heading size="md" class="mb-4">Periode & Catatan</flux:heading>
            <div class="grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="openDate" type="date" label="Tanggal Buka (opsional)" />
                <flux:input wire:model="closeDate" type="date" label="Tanggal Tutup (opsional)" />
            </div>
            <div class="mt-4">
                <flux:textarea wire:model="notes" label="Catatan Tambahan" rows="2" />
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <flux:button variant="ghost" :href="route('requests.show', $this->manpowerRequest)" wire:navigate type="button">
                Batal
            </flux:button>
            <flux:button variant="primary" type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">Buat Lowongan</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </flux:button>
        </div>
    </form>
</div>
