<div>
    <x-page-header
        title="Tambah Kandidat"
        description="Lengkapi data kandidat baru. Kandidat dapat langsung didaftarkan ke lowongan."
        :breadcrumbs="[
            ['label' => 'Kandidat', 'href' => route('candidates.index')],
            ['label' => 'Tambah'],
        ]"
    />

    <form wire:submit="save" class="space-y-5">
        {{-- Personal --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4 flex items-center gap-2">
                <span class="flex size-6 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">1</span>
                Data Pribadi
            </h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2"><flux:input wire:model="fullName" label="Nama Lengkap" required /></div>
                <flux:input wire:model="email" type="email" label="Email" required />
                <flux:input wire:model="phone" label="Nomor Telepon" placeholder="08xxxxxxxxxx" />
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

        {{-- Education --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4 flex items-center gap-2">
                <span class="flex size-6 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">2</span>
                Pendidikan
            </h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <flux:select wire:model="lastEducation" label="Pendidikan Terakhir">
                    <flux:select.option value="">— Pilih —</flux:select.option>
                    @foreach($this->educationLevels as $l)
                        <flux:select.option value="{{ $l['value'] }}">{{ $l['label'] }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="graduationYear" type="number" label="Tahun Lulus" min="1990" :max="date('Y')" />
                <flux:input wire:model="educationInstitution" label="Institusi Pendidikan" />
                <flux:input wire:model="educationMajor" label="Program Studi" />
                <flux:input wire:model="gpa" type="number" step="0.01" label="IPK (0–4)" min="0" max="4" />
            </div>
        </div>

        {{-- Experience --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4 flex items-center gap-2">
                <span class="flex size-6 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">3</span>
                Pengalaman & Keahlian
            </h3>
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

        {{-- Application + Notes --}}
        <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
            <h3 class="text-sm font-semibold text-[#243447] mb-4 flex items-center gap-2">
                <span class="flex size-6 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">4</span>
                Lamaran & Catatan
            </h3>
            <div class="space-y-4">
                <flux:select wire:model="vacancyId" label="Daftarkan ke Lowongan (opsional)">
                    <flux:select.option value="">— Tidak didaftarkan sekarang —</flux:select.option>
                    @foreach($this->openVacancies as $v)
                        <flux:select.option value="{{ $v->id }}">{{ $v->vacancy_number }} — {{ $v->title }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:textarea wire:model="notes" label="Catatan SDM (opsional)" rows="2" />
            </div>
        </div>

        <div class="flex justify-end gap-3 pb-6">
            <flux:button variant="ghost" :href="route('candidates.index')" wire:navigate type="button">Batal</flux:button>
            <flux:button variant="primary" type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">Simpan Kandidat</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </flux:button>
        </div>
    </form>
</div>
