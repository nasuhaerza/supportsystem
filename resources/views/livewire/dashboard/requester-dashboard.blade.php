<div class="space-y-6">
    <div>
        <flux:heading size="xl">Dashboard</flux:heading>
        <flux:subheading>Selamat datang, {{ auth()->user()->name }}.</flux:subheading>
    </div>

    {{-- ── Profile Card ─────────────────────────────────────────────────── --}}
    <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="flex items-center gap-4">
            <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" size="lg" />
            <div>
                <div class="font-semibold text-lg">{{ auth()->user()->name }}</div>
                <div class="text-sm text-zinc-500">{{ auth()->user()->email }}</div>
                <div class="mt-1 flex gap-2">
                    @foreach(auth()->user()->roles as $role)
                        <flux:badge size="sm" variant="pill">{{ $role->display_name }}</flux:badge>
                    @endforeach
                    @if(auth()->user()->division)
                        <flux:badge size="sm" variant="pill" color="blue">
                            {{ auth()->user()->division->name }}
                        </flux:badge>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── Coming Soon ─────────────────────────────────────────────────── --}}
    <div class="rounded-xl border border-dashed border-zinc-300 bg-zinc-50 p-10 text-center dark:border-zinc-600 dark:bg-zinc-800/50">
        <flux:icon name="document-plus" class="mx-auto mb-3 size-12 text-zinc-300 dark:text-zinc-600" />
        <flux:heading size="lg" class="mb-1">Modul Pengajuan SDM</flux:heading>
        <flux:subheading>Fitur pengajuan kebutuhan tenaga kerja akan tersedia pada tahap berikutnya.</flux:subheading>
    </div>
</div>

