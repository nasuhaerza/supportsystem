<x-layouts.auth :title="__('Akun Belum Dikonfigurasi')">
    <div class="flex flex-col items-center gap-6 text-center">
        <div class="rounded-full bg-yellow-100 p-4 dark:bg-yellow-900">
            <flux:icon name="clock" class="size-10 text-yellow-600 dark:text-yellow-400" />
        </div>

        <div>
            <flux:heading size="xl">Akun Menunggu Konfigurasi</flux:heading>
            <flux:subheading class="mt-2">
                Akun Anda telah terdaftar, tetapi belum mendapat role dan divisi.<br>
                Hubungi Administrator untuk mengaktifkan akses Anda.
            </flux:subheading>
        </div>

        <div class="w-full rounded-xl border border-zinc-200 bg-zinc-50 p-4 text-left dark:border-zinc-700 dark:bg-zinc-800">
            <div class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Akun Anda:</div>
            <div class="mt-1 text-sm text-zinc-500">{{ auth()->user()->email }}</div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <flux:button type="submit" class="w-full" variant="ghost">
                Keluar
            </flux:button>
        </form>
    </div>
</x-layouts.auth>
