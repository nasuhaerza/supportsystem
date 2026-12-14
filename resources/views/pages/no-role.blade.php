<x-layouts::auth.simple :title="__('Akun Belum Dikonfigurasi')">
    <div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-8 flex flex-col items-center gap-6 text-center">
        <div class="flex size-16 items-center justify-center rounded-full bg-amber-50 border-2 border-amber-100">
            <flux:icon name="clock" class="size-8 text-amber-500" />
        </div>

        <div>
            <h2 class="text-xl font-bold text-[#243447]">Akun Menunggu Konfigurasi</h2>
            <p class="mt-2 text-sm text-[#66758a] leading-relaxed max-w-xs mx-auto">
                Akun Anda telah terdaftar, tetapi belum mendapat akses role dan divisi.
                Hubungi Administrator untuk mengaktifkan akses Anda.
            </p>
        </div>

        <div class="w-full rounded-lg border border-[#e5eaf0] bg-[#f6f8fb] px-4 py-3">
            <p class="text-xs text-[#66758a]">Akun terdaftar</p>
            <p class="text-sm font-medium text-[#243447] mt-0.5">{{ auth()->user()->email }}</p>
        </div>

        <div class="text-xs text-[#94a3b8] leading-relaxed">
            Setelah administrator menetapkan role Anda, silakan masuk kembali ke sistem.
        </div>

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit"
                class="w-full rounded-lg border border-[#e5eaf0] bg-white px-4 py-2.5 text-sm font-medium text-[#243447] hover:bg-[#f6f8fb] transition-colors">
                Keluar dari Akun
            </button>
        </form>
    </div>
</x-layouts::auth.simple>
