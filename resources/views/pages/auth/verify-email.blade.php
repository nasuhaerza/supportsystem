<x-layouts::auth.simple :title="__('Verifikasi Email')">
    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-8 flex flex-col items-center gap-6 text-center">
        <div class="flex size-16 items-center justify-center rounded-full bg-[#eaf3f9] border-2 border-[#a9cde9]">
            <flux:icon name="envelope" class="size-8 text-[#2878a8]" />
        </div>

        <div>
            <h2 class="text-xl font-bold text-[#243447]">Verifikasi Email Anda</h2>
            <p class="mt-2 text-sm text-[#66758a] leading-relaxed max-w-xs mx-auto">
                Kami telah mengirimkan tautan verifikasi ke alamat email Anda.
                Silakan periksa kotak masuk dan klik tautan tersebut.
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="w-full rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                Tautan verifikasi baru telah dikirim ke alamat email Anda.
            </div>
        @endif

        <div class="w-full space-y-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                    class="w-full rounded-lg bg-[#123b68] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#164b7a] transition-colors">
                    Kirim Ulang Email Verifikasi
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" data-test="logout-button"
                    class="w-full rounded-lg border border-[#e5eaf0] bg-white px-4 py-2.5 text-sm font-medium text-[#66758a] hover:bg-[#f6f8fb] transition-colors">
                    Keluar dari Akun
                </button>
            </form>
        </div>
    </div>
</x-layouts::auth.simple>
