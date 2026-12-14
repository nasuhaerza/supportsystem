<x-layouts::auth.simple :title="__('Konfirmasi Password')">
    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-8 flex flex-col gap-6">
        <div class="text-center">
            <div class="mx-auto mb-4 flex size-12 items-center justify-center rounded-full bg-[#eaf3f9]">
                <flux:icon name="shield-check" class="size-6 text-[#2878a8]" />
            </div>
            <h2 class="text-xl font-bold text-[#243447]">Konfirmasi Password</h2>
            <p class="mt-1.5 text-sm text-[#66758a]">
                Area ini memerlukan konfirmasi ulang password sebelum melanjutkan.
            </p>
        </div>

        <x-auth-session-status :status="session('status')" />
        <x-passkey-verify
            options-route="passkey.confirm-options"
            submit-route="passkey.confirm"
            :label="__('Konfirmasi dengan Passkey')"
            :loading-label="__('Mengkonfirmasi...')"
            :separator="__('Atau konfirmasi dengan password')"
        />

        <form method="POST" action="{{ route('password.confirm.store') }}" class="flex flex-col gap-4">
            @csrf
            <flux:input name="password" label="Password" type="password" required
                autocomplete="current-password" placeholder="Masukkan password" viewable
                class="bg-[#f6f8fb] border-[#e5eaf0]" />
            @error('password')
                <p class="text-xs text-red-600">{{ $message }}</p>
            @enderror
            <button type="submit" data-test="confirm-password-button"
                class="w-full rounded-lg bg-[#123b68] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#164b7a] transition-colors">
                Konfirmasi
            </button>
        </form>
    </div>
</x-layouts::auth.simple>
