<x-layouts::auth.split :title="__('Daftar Akun')">

    <div class="flex flex-col gap-7">
        {{-- Heading --}}
        <div>
            <h2 class="text-2xl font-bold text-[#243447] tracking-tight">Buat akun baru</h2>
            <p class="mt-1 text-sm text-[#66758a]">Lengkapi data di bawah untuk mendaftar</p>
        </div>

        {{-- Notice --}}
        <div class="flex gap-3 rounded-lg border border-[#a9cde9] bg-[#eaf3f9] px-4 py-3">
            <flux:icon name="information-circle" class="size-4 text-[#2878a8] shrink-0 mt-0.5" />
            <p class="text-xs text-[#1d5f91] leading-relaxed">
                Setelah mendaftar, administrator akan menetapkan role dan divisi untuk akun Anda sebelum Anda dapat mengakses fitur sistem.
            </p>
        </div>

        {{-- Session Status --}}
        <x-auth-session-status :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-5" data-test="register-user-button">
            @csrf

            <div>
                <flux:input
                    name="name"
                    label="Nama Lengkap"
                    :value="old('name')"
                    type="text"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Nama sesuai identitas resmi"
                    class="bg-white border-[#e5eaf0]"
                />
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <flux:input
                    name="email"
                    label="Alamat Email"
                    :value="old('email')"
                    type="email"
                    required
                    autocomplete="email"
                    placeholder="nama@undira.ac.id"
                    class="bg-white border-[#e5eaf0]"
                />
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <flux:input
                    name="password"
                    label="Password"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    viewable
                    class="bg-white border-[#e5eaf0]"
                />
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <flux:input
                    name="password_confirmation"
                    label="Konfirmasi Password"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                    viewable
                    class="bg-white border-[#e5eaf0]"
                />
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-[#123b68] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#164b7a] active:bg-[#0d2d52] transition-colors focus:outline-none focus:ring-2 focus:ring-[#2878a8] focus:ring-offset-2">
                Buat Akun
            </button>
        </form>

        <p class="text-center text-sm text-[#66758a]">
            Sudah punya akun?
            <a href="{{ route('login') }}" wire:navigate class="font-medium text-[#2878a8] hover:text-[#1d5f91]">
                Masuk sekarang
            </a>
        </p>
    </div>

</x-layouts::auth.split>
