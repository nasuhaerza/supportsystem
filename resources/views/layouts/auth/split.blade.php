<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#f6f8fb] antialiased">
        <div class="flex min-h-screen">

            {{-- ── Left branding panel ─────────────────────────────── --}}
            <div class="hidden lg:flex lg:w-[45%] xl:w-[42%] flex-col bg-[#123b68] relative overflow-hidden">
                {{-- Subtle decorative circles --}}
                <div class="absolute -top-32 -left-32 size-80 rounded-full bg-white/5"></div>
                <div class="absolute top-1/2 -right-24 size-64 rounded-full bg-[#2878a8]/30"></div>
                <div class="absolute -bottom-16 left-1/4 size-56 rounded-full bg-white/5"></div>

                {{-- Logo + app name --}}
                <div class="relative z-10 p-10">
                    <div class="flex items-center gap-3">
                        <div class="flex size-10 items-center justify-center rounded-xl bg-white/20">
                            <x-app-logo-icon class="size-6 fill-current text-white" />
                        </div>
                        <div>
                            <div class="text-base font-bold text-white leading-tight">SPK SDM</div>
                            <div class="text-[11px] text-white/50 leading-tight">Universitas Dian Nusantara</div>
                        </div>
                    </div>
                </div>

                {{-- Center messaging --}}
                <div class="relative z-10 flex flex-1 flex-col justify-center px-10 pb-10">
                    <div class="mb-6">
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-white/70 mb-5">
                            <flux:icon name="shield-check" class="size-3.5" />
                            Sistem Resmi UNDIRA
                        </div>
                        <h1 class="text-3xl font-bold text-white leading-snug mb-3">
                            Sistem Informasi<br>Pengajuan Kebutuhan<br>
                            <span class="text-[#5ec689]">Sumber Daya Manusia</span>
                        </h1>
                        <p class="text-sm text-white/60 leading-relaxed max-w-sm">
                            Platform digital untuk mengelola pengajuan kebutuhan SDM, proses persetujuan berjenjang, rekrutmen, dan seleksi kandidat secara terintegrasi.
                        </p>
                    </div>

                    {{-- Feature pills --}}
                    <div class="flex flex-col gap-2 mt-4">
                        @foreach([
                            ['icon' => 'document-check', 'text' => 'Pengajuan & Approval Berjenjang'],
                            ['icon' => 'briefcase',      'text' => 'Manajemen Lowongan & Kandidat'],
                            ['icon' => 'chart-bar',      'text' => 'Seleksi AHP-TOPSIS (Segera)'],
                        ] as $f)
                            <div class="flex items-center gap-3 text-sm text-white/70">
                                <div class="flex size-6 shrink-0 items-center justify-center rounded-md bg-white/10">
                                    <flux:icon :name="$f['icon']" class="size-3.5 text-[#5ec689]" />
                                </div>
                                {{ $f['text'] }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Bottom attribution --}}
                <div class="relative z-10 px-10 pb-6">
                    <p class="text-[11px] text-white/30">© {{ date('Y') }} Universitas Dian Nusantara. Hak cipta dilindungi.</p>
                </div>
            </div>

            {{-- ── Right form panel ────────────────────────────────── --}}
            <div class="flex flex-1 flex-col items-center justify-center px-6 py-10 lg:px-12 xl:px-16">
                {{-- Mobile logo --}}
                <div class="flex items-center gap-2 mb-8 lg:hidden">
                    <div class="flex size-9 items-center justify-center rounded-xl bg-[#123b68]">
                        <x-app-logo-icon class="size-5 fill-current text-white" />
                    </div>
                    <div>
                        <div class="text-sm font-bold text-[#123b68]">SPK SDM</div>
                        <div class="text-[10px] text-[#66758a]">Universitas Dian Nusantara</div>
                    </div>
                </div>

                <div class="w-full max-w-[380px]">
                    {{ $slot }}
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
