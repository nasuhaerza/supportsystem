<div class="space-y-6">
    <div>
        <flux:heading size="xl">Dashboard SDM</flux:heading>
        <flux:subheading>Selamat datang, {{ auth()->user()->name }}.</flux:subheading>
    </div>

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

    <div class="grid gap-4 sm:grid-cols-3">
        @foreach([
            ['icon' => 'document-text', 'label' => 'Review Pengajuan', 'color' => 'blue'],
            ['icon' => 'briefcase',     'label' => 'Kelola Lowongan',   'color' => 'green'],
            ['icon' => 'chart-bar',     'label' => 'Seleksi AHP-TOPSIS','color' => 'purple'],
        ] as $item)
            <div class="rounded-xl border border-dashed border-zinc-300 bg-zinc-50 p-6 text-center dark:border-zinc-600 dark:bg-zinc-800/50">
                <flux:icon :name="$item['icon']" class="mx-auto mb-2 size-8 text-zinc-300 dark:text-zinc-600" />
                <div class="font-medium text-sm">{{ $item['label'] }}</div>
                <flux:badge size="sm" variant="pill" class="mt-2">Segera</flux:badge>
            </div>
        @endforeach
    </div>
</div>

