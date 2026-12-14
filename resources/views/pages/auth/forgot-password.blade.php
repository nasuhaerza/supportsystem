<x-layouts::auth.simple :title="__('Lupa Password')">

    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-8 flex flex-col gap-6">
        <div class="text-center">
            <div class="mx-auto mb-4 flex size-12 items-center justify-center rounded-full bg-[#eaf3f9]">
                <flux:icon name="key" class="size-6 text-[#2878a8]" />
            </div>
            <h2 class="text-xl font-bold text-[#243447]">Reset Password</h2>
            <p class="mt-1.5 text-sm text-[#66758a]">
                Masukkan email Anda dan kami akan mengirimkan tautan untuk reset password.
            </p>
        </div>

        <x-auth-session-status :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-4">
            @csrf
            <div>
                <flux:input
                    name="email"
                    label="Alamat Email"
                    :value="old('email')"
                    type="email"
                    required
                    autofocus
                    placeholder="nama@undira.ac.id"
                    class="bg-[#f6f8fb] border-[#e5eaf0]"
                />
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-[#123b68] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#164b7a] transition-colors">
                Kirim Tautan Reset
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('login') }}" wire:navigate class="text-sm text-[#2878a8] hover:text-[#1d5f91] font-medium">
                ← Kembali ke halaman masuk
            </a>
        </div>
    </div>

</x-layouts::auth.simple>
