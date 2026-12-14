<div>
    <x-page-header
        :title="'Edit — '.$candidate->full_name"
        :breadcrumbs="[
            ['label' => 'Kandidat', 'href' => route('candidates.index')],
            ['label' => $candidate->full_name, 'href' => route('candidates.show', $candidate)],
            ['label' => 'Edit'],
        ]"
    />

    <form wire:submit="save" class="space-y-5">
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4">Data Pribadi</h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2"><flux:input wire:model="fullName" label="Nama Lengkap" required /></div>
                <flux:input wire:model="email" type="email" label="Email" required />
                <flux:input wire:model="phone" label="Nomor Telepon" />
                <flux:input wire:model="dateOfBirth" type="date" label="Tanggal Lahir" />
                <flux:select wire:model="gender" label="Jenis Kelamin">
                    <flux:select.option value="">— Pilih —</flux:select.option>
                    <flux:select.option value="male">Laki-laki</flux:select.option>
                    <flux:select.option value="female">Perempuan</flux:select.option>
                </flux:select>
                <div class="sm:col-span-2">
                    <flux:textarea wire:model="address" label="Alamat" rows="2" />
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4">Pendidikan</h3>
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
                <flux:input wire:model="gpa" type="number" step="0.01" label="IPK (0–4)" min="0" max="4" />
            </div>
        </div>

        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4">Pengalaman & Keahlian</h3>
            <div class="space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <flux:input wire:model="yearsOfExperience" type="number" label="Lama Pengalaman (tahun)" min="0" />
                    <flux:select wire:model="currentEmploymentStatus" label="Status Pekerjaan">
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

        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <flux:textarea wire:model="notes" label="Catatan SDM" rows="2" />
        </div>

        <div class="flex justify-end gap-3 pb-6">
            <flux:button variant="ghost" :href="route('candidates.show', $candidate)" wire:navigate type="button">Batal</flux:button>
            <flux:button variant="primary" type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">Simpan Perubahan</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </flux:button>
        </div>
    </form>
</div>
