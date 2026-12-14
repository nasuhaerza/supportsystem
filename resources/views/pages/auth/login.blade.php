<x-layouts::auth.split :title="__('Masuk')">

    <div class="flex flex-col gap-7">
        {{-- Heading --}}
        <div>
            <h2 class="text-2xl font-bold text-[#243447] tracking-tight">Selamat datang kembali</h2>
            <p class="mt-1 text-sm text-[#66758a]">Masuk ke akun SPK SDM Anda</p>
        </div>

        {{-- Session Status --}}
        <x-auth-session-status :status="session('status')" />

        {{-- Passkey option --}}
        <x-passkey-verify />

        {{-- Login Form --}}
        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
            @csrf

            <div>
                <flux:input
                    name="email"
                    label="Alamat Email"
                    :value="old('email')"
                    type="email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nama@undira.ac.id"
                    class="bg-white border-[#e5eaf0] focus:border-[#2878a8]"
                />
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="text-sm font-medium text-[#243447]">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" wire:navigate
                           class="text-xs text-[#2878a8] hover:text-[#1d5f91] font-medium">
                            Lupa password?
                        </a>
                    @endif
                </div>
                <flux:input
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    viewable
                    class="bg-white border-[#e5eaf0]"
                />
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <flux:checkbox name="remember" label="Ingat saya di perangkat ini" :checked="old('remember')" />

            <button type="submit" data-test="login-button"
                class="w-full rounded-lg bg-[#123b68] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#164b7a] active:bg-[#0d2d52] transition-colors focus:outline-none focus:ring-2 focus:ring-[#2878a8] focus:ring-offset-2">
                Masuk ke Sistem
            </button>
        </form>

        {{-- Register link --}}
        <p class="text-center text-sm text-[#66758a]">
            Belum punya akun?
            <a href="{{ route('register') }}" wire:navigate class="font-medium text-[#2878a8] hover:text-[#1d5f91]">
                Daftar sekarang
            </a>
        </p>
    </div>

</x-layouts::auth.split>
