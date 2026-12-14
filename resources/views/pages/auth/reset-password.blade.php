<x-layouts::auth.simple :title="__('Reset Password')">
    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-8 flex flex-col gap-6">
        <div class="text-center">
            <div class="mx-auto mb-4 flex size-12 items-center justify-center rounded-full bg-[#eaf6ee]">
                <flux:icon name="lock-open" class="size-6 text-[#25834b]" />
            </div>
            <h2 class="text-xl font-bold text-[#243447]">Buat Password Baru</h2>
            <p class="mt-1.5 text-sm text-[#66758a]">Masukkan password baru untuk akun Anda.</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="flex flex-col gap-4">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <flux:input name="email" label="Alamat Email" type="email"
                :value="old('email', $request->email)"
                required autocomplete="username"
                class="bg-[#f6f8fb] border-[#e5eaf0]" />
            @error('email')
                <p class="-mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror

            <flux:input name="password" label="Password Baru" type="password"
                required autocomplete="new-password"
                placeholder="Minimal 8 karakter" viewable
                class="bg-[#f6f8fb] border-[#e5eaf0]" />
            @error('password')
                <p class="-mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror

            <flux:input name="password_confirmation" label="Konfirmasi Password" type="password"
                required autocomplete="new-password"
                placeholder="Ulangi password" viewable
                class="bg-[#f6f8fb] border-[#e5eaf0]" />

            <button type="submit"
                class="w-full rounded-lg bg-[#123b68] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#164b7a] transition-colors">
                Reset Password
            </button>
        </form>
    </div>
</x-layouts::auth.simple>
