<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#f6f8fb] text-[#243447] antialiased">

        {{-- ── Sidebar ─────────────────────────────────────────────── --}}
        <flux:sidebar sticky collapsible="mobile"
            class="border-e-0 !bg-[#123b68] text-white">

            {{-- Brand --}}
            <flux:sidebar.header class="border-b border-white/10 pb-4">
                <div class="flex items-center gap-3">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-white/15">
                        <x-app-logo-icon class="size-5 fill-current text-white" />
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-bold text-white leading-tight tracking-tight">SPK SDM</div>
                        <div class="text-[10px] text-white/60 leading-tight truncate">Sistem Pengajuan Kebutuhan SDM</div>
                    </div>
                </div>
                <flux:sidebar.collapse class="lg:hidden text-white/60 hover:text-white ml-auto" />
            </flux:sidebar.header>

            {{-- ── Navigation ───────────────────────────────────────── --}}
            <flux:sidebar.nav class="mt-2 px-2">

                {{-- ADMIN --}}
                @if(auth()->user()->hasRole('admin'))
                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Administrasi
                        </div>
                        <x-nav-item icon="squares-2x2" :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            Dashboard
                        </x-nav-item>
                    </div>

                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Master Data
                        </div>
                        <x-nav-item icon="users" :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                            Pengguna
                        </x-nav-item>
                        <x-nav-item icon="shield-check" :href="route('admin.roles')" :active="request()->routeIs('admin.roles')">
                            Role & Permission
                        </x-nav-item>
                        <x-nav-item icon="building-office-2" :href="route('admin.divisions')" :active="request()->routeIs('admin.divisions')">
                            Divisi
                        </x-nav-item>
                        <x-nav-item icon="clipboard-document-list" :href="route('admin.audit-logs')" :active="request()->routeIs('admin.audit-logs')">
                            Audit Log
                        </x-nav-item>
                    </div>

                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Manpower Planning
                        </div>
                        <x-nav-item icon="document-text" :href="route('requests.index')" :active="request()->routeIs('requests.*')">
                            Semua Pengajuan
                        </x-nav-item>
                        <x-nav-item icon="clipboard-document-check" :href="route('approvals.index')" :active="request()->routeIs('approvals.*')">
                            Approval Inbox
                        </x-nav-item>
                    </div>

                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Rekrutmen
                        </div>
                        <x-nav-item icon="briefcase" :href="route('vacancies.index')" :active="request()->routeIs('vacancies.*')">
                            Lowongan
                        </x-nav-item>
                        <x-nav-item icon="user-group" :href="route('candidates.index')" :active="request()->routeIs('candidates.*')">
                            Kandidat
                        </x-nav-item>
                    </div>
                @endif

                {{-- SDM --}}
                @if(auth()->user()->hasRole('sdm') && !auth()->user()->hasRole('admin'))
                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Utama
                        </div>
                        <x-nav-item icon="squares-2x2" :href="route('sdm.dashboard')" :active="request()->routeIs('sdm.dashboard')">
                            Dashboard
                        </x-nav-item>
                    </div>

                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Manpower Planning
                        </div>
                        <x-nav-item icon="clipboard-document-check" :href="route('approvals.index')" :active="request()->routeIs('approvals.*')">
                            Approval Inbox
                        </x-nav-item>
                        <x-nav-item icon="document-text" :href="route('requests.index')" :active="request()->routeIs('requests.*')">
                            Semua Pengajuan
                        </x-nav-item>
                    </div>

                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Rekrutmen
                        </div>
                        <x-nav-item icon="briefcase" :href="route('vacancies.index')" :active="request()->routeIs('vacancies.*')">
                            Lowongan
                        </x-nav-item>
                        <x-nav-item icon="user-group" :href="route('candidates.index')" :active="request()->routeIs('candidates.*')">
                            Kandidat
                        </x-nav-item>
                    </div>

                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Segera
                        </div>
                        <div class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-white/40 cursor-not-allowed select-none">
                            <flux:icon name="chart-bar" class="size-4 shrink-0" />
                            <span class="flex-1 truncate">Seleksi AHP-TOPSIS</span>
                            <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] font-medium">Soon</span>
                        </div>
                    </div>
                @endif

                {{-- Finance --}}
                @if(auth()->user()->hasRole('finance') && !auth()->user()->hasRole('admin'))
                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Utama
                        </div>
                        <x-nav-item icon="squares-2x2" :href="route('finance.dashboard')" :active="request()->routeIs('finance.dashboard')">
                            Dashboard
                        </x-nav-item>
                    </div>
                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Manpower Planning
                        </div>
                        <x-nav-item icon="clipboard-document-check" :href="route('approvals.index')" :active="request()->routeIs('approvals.*')">
                            Approval Inbox
                        </x-nav-item>
                        <x-nav-item icon="document-text" :href="route('requests.index')" :active="request()->routeIs('requests.*')">
                            Pengajuan
                        </x-nav-item>
                    </div>
                @endif

                {{-- Pimpinan --}}
                @if(auth()->user()->hasRole('pimpinan') && !auth()->user()->hasRole('admin'))
                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Utama
                        </div>
                        <x-nav-item icon="squares-2x2" :href="route('pimpinan.dashboard')" :active="request()->routeIs('pimpinan.dashboard')">
                            Dashboard
                        </x-nav-item>
                    </div>
                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Manpower Planning
                        </div>
                        <x-nav-item icon="clipboard-document-check" :href="route('approvals.index')" :active="request()->routeIs('approvals.*')">
                            Approval Inbox
                        </x-nav-item>
                        <x-nav-item icon="document-text" :href="route('requests.index')" :active="request()->routeIs('requests.*')">
                            Pengajuan
                        </x-nav-item>
                    </div>
                @endif

                {{-- Requester --}}
                @if(auth()->user()->hasRole('requester') && !auth()->user()->hasRole('admin'))
                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Utama
                        </div>
                        <x-nav-item icon="squares-2x2" :href="route('requester.requester-dashboard')" :active="request()->routeIs('requester.*')">
                            Dashboard
                        </x-nav-item>
                    </div>
                    <div class="mb-1">
                        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-widest text-white/40 mb-1">
                            Manpower Planning
                        </div>
                        <x-nav-item icon="document-text" :href="route('requests.index')" :active="request()->routeIs('requests.index')">
                            Pengajuan Saya
                        </x-nav-item>
                        <x-nav-item icon="plus-circle" :href="route('requests.create')" :active="request()->routeIs('requests.create')">
                            Buat Pengajuan
                        </x-nav-item>
                    </div>
                @endif

            </flux:sidebar.nav>

            <flux:spacer />

            {{-- ── Bottom: Profile ──────────────────────────────────── --}}
            <div class="border-t border-white/10 p-3">
                <flux:dropdown position="top" align="start" class="w-full">
                    <button class="flex w-full items-center gap-3 rounded-lg px-2 py-2 text-sm hover:bg-white/10 transition-colors">
                        <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-white/20 text-white text-xs font-semibold">
                            {{ auth()->user()->initials() }}
                        </div>
                        <div class="min-w-0 flex-1 text-left">
                            <div class="truncate text-sm font-medium text-white leading-tight">{{ auth()->user()->name }}</div>
                            <div class="truncate text-[11px] text-white/50 leading-tight">{{ auth()->user()->email }}</div>
                        </div>
                        <flux:icon name="chevrons-up-down" class="size-4 text-white/40 shrink-0" />
                    </button>

                    <flux:menu>
                        <div class="px-3 py-2 border-b border-zinc-100">
                            <div class="text-xs font-medium text-zinc-800 truncate">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-zinc-500 truncate">{{ auth()->user()->email }}</div>
                        </div>
                        <flux:menu.item :href="route('profile.edit')" icon="user-circle" wire:navigate>
                            Profil & Pengaturan
                        </flux:menu.item>
                        @if(auth()->user()->hasRole('admin'))
                            <flux:menu.separator />
                            <flux:menu.item :href="route('admin.users')" icon="users" wire:navigate>
                                Kelola Pengguna
                            </flux:menu.item>
                        @endif
                        <flux:menu.separator />
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item as="button" type="submit"
                                icon="arrow-right-start-on-rectangle"
                                class="w-full cursor-pointer text-red-600 hover:bg-red-50">
                                Keluar
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </div>
        </flux:sidebar>

        {{-- ── Mobile Header ────────────────────────────────────────── --}}
        <flux:header class="lg:hidden border-b border-[#e5eaf0] bg-white px-4">
            <flux:sidebar.toggle class="text-[#243447]" icon="bars-2" inset="left" />
            <div class="flex items-center gap-2">
                <div class="flex size-7 items-center justify-center rounded-lg bg-[#123b68]">
                    <x-app-logo-icon class="size-4 fill-current text-white" />
                </div>
                <span class="text-sm font-semibold text-[#123b68]">SPK SDM</span>
            </div>
            <flux:spacer />
            <x-notification-bell />
            <flux:dropdown position="bottom" align="end">
                <button class="flex size-8 items-center justify-center rounded-full bg-[#123b68] text-white text-xs font-semibold">
                    {{ auth()->user()->initials() }}
                </button>
                <flux:menu>
                    <flux:menu.item :href="route('profile.edit')" icon="user-circle" wire:navigate>Profil</flux:menu.item>
                    <flux:menu.separator />
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full cursor-pointer">
                            Keluar
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{-- ── Main Content ─────────────────────────────────────────── --}}
        <flux:main class="bg-[#f6f8fb] min-h-screen">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </flux:main>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
