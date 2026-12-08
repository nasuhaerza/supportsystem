<div>
    <div class="mb-4 text-sm text-zinc-500">
        <flux:link :href="route('candidates.index')" wire:navigate>Kandidat</flux:link>
        <span class="mx-1">/</span>
        <span class="text-zinc-900 dark:text-zinc-100">Tambah</span>
    </div>

    <div class="mb-6">
        <flux:heading size="xl">Tambah Kandidat</flux:heading>
        <flux:subheading>Lengkapi data kandidat baru. Kandidat dapat langsung didaftarkan ke lowongan.</flux:subheading>
    </div>

    <form wire:submit="save">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 mb-5">
            <flux:heading size="md" class="mb-4">Data Pribadi</flux:heading>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <flux:input wire:model="fullName" label="Nama Lengkap" required />
                </div>
                <flux:input wire:model="email" type="email" label="Email" required />
                <flux:input wire:model="phone" label="Nomor Telepon" />
                <flux:input wire:model="dateOfBirth" type="date" label="Tanggal Lahir (opsional)" />
                <flux:select wire:model="gender" label="Jenis Kelamin (opsional)">
                    <flux:select.option value="">— Pilih —</flux:select.option>
                    <flux:select.option value="male">Laki-laki</flux:select.option>
                    <flux:select.option value="female">Perempuan</flux:select.option>
                </flux:select>
                <div class="sm:col-span-2">
                    <flux:textarea wire:model="address" label="Alamat (opsional)" rows="2" />
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 mb-5">
            <flux:heading size="md" class="mb-4">Pendidikan</flux:heading>
            <div class="grid gap-4 sm:grid-cols-2">
                <flux:select wire:model="lastEducation" label="Pendidikan Terakhir">
                    <flux:select.option value="">— Pilih —</flux:select.option>
                    @foreach($this->educationLevels as $l)
                        <flux:select.option value="{{ $l['value'] }}">{{ $l['label'] }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="graduationYear" type="number" label="Tahun Lulus" min="1990" />
                <flux:input wire:model="educationInstitution" label="Institusi Pendidikan" />
                <flux:input wire:model="educationMajor" label="Program Studi" />
                <flux:input wire:model="gpa" type="number" step="0.01" label="IPK / GPA (0–4)" min="0" max="4" />
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 mb-5">
            <flux:heading size="md" class="mb-4">Pengalaman & Keahlian</flux:heading>
            <div class="space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <flux:input wire:model="yearsOfExperience" type="number" label="Lama Pengalaman (tahun)" min="0" />
                    <flux:select wire:model="currentEmploymentStatus" label="Status Pekerjaan Saat Ini">
                        <flux:select.option value="">— Pilih —</flux:select.option>
                        <flux:select.option value="employed">Bekerja</flux:select.option>
                        <flux:select.option value="unemployed">Tidak Bekerja</flux:select.option>
                        <flux:select.option value="freelance">Freelance</flux:select.option>
                    </flux:select>
                </div>
                <flux:textarea wire:model="experienceSummary" label="Ringkasan Pengalaman" rows="3" />
                <flux:textarea wire:model="skills" label="Keahlian" rows="2" />
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 mb-5">
            <flux:heading size="md" class="mb-4">Lamaran (opsional)</flux:heading>
            <flux:select wire:model="vacancyId" label="Daftarkan ke Lowongan">
                <flux:select.option value="">— Tidak didaftarkan sekarang —</flux:select.option>
                @foreach($this->openVacancies as $v)
                    <flux:select.option value="{{ $v->id }}">{{ $v->vacancy_number }} — {{ $v->title }}</flux:select.option>
                @endforeach
            </flux:select>
            <div class="mt-4">
                <flux:textarea wire:model="notes" label="Catatan SDM (opsional)" rows="2" />
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <flux:button variant="ghost" :href="route('candidates.index')" wire:navigate type="button">Batal</flux:button>
            <flux:button variant="primary" type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">Simpan Kandidat</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </flux:button>
        </div>
    </form>
</div>
