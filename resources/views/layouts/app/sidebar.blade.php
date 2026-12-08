<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">

        <flux:sidebar sticky collapsible="mobile"
            class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">

            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>

                {{-- ── Admin ─────────────────────────────────────────── --}}
                @if(auth()->user()->hasRole('admin'))
                    <flux:sidebar.group heading="Administrator">
                        <flux:sidebar.item icon="home"
                            :href="route('admin.dashboard')"
                            :current="request()->routeIs('admin.dashboard')"
                            wire:navigate>
                            Dashboard
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="users"
                            :href="route('admin.users')"
                            :current="request()->routeIs('admin.users')"
                            wire:navigate>
                            Pengguna
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="shield-check"
                            :href="route('admin.roles')"
                            :current="request()->routeIs('admin.roles')"
                            wire:navigate>
                            Role & Permission
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="building-office"
                            :href="route('admin.divisions')"
                            :current="request()->routeIs('admin.divisions')"
                            wire:navigate>
                            Divisi
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="clipboard-document-list"
                            :href="route('admin.audit-logs')"
                            :current="request()->routeIs('admin.audit-logs')"
                            wire:navigate>
                            Audit Log
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif

                {{-- ── SDM ───────────────────────────────────────────── --}}
                @if(auth()->user()->hasRole('sdm'))
                    <flux:sidebar.group heading="SDM">
                        <flux:sidebar.item icon="home"
                            :href="route('sdm.dashboard')"
                            :current="request()->routeIs('sdm.dashboard')"
                            wire:navigate>
                            Dashboard
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="clipboard-document-check"
                            :href="route('approvals.index')"
                            :current="request()->routeIs('approvals.*')"
                            wire:navigate>
                            Approval Inbox
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="document-text"
                            :href="route('requests.index')"
                            :current="request()->routeIs('requests.*')"
                            wire:navigate>
                            Semua Pengajuan
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="briefcase"
                            :href="route('vacancies.index')"
                            :current="request()->routeIs('vacancies.*')"
                            wire:navigate>
                            Lowongan
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="user-group"
                            :href="route('candidates.index')"
                            :current="request()->routeIs('candidates.*')"
                            wire:navigate>
                            Kandidat
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="chart-bar" disabled>
                            Seleksi AHP-TOPSIS
                            <flux:badge size="sm" variant="pill" class="ml-auto">Segera</flux:badge>
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif

                {{-- ── Finance ────────────────────────────────────────── --}}
                @if(auth()->user()->hasRole('finance'))
                    <flux:sidebar.group heading="Finance">
                        <flux:sidebar.item icon="home"
                            :href="route('finance.dashboard')"
                            :current="request()->routeIs('finance.dashboard')"
                            wire:navigate>
                            Dashboard
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="clipboard-document-check"
                            :href="route('approvals.index')"
                            :current="request()->routeIs('approvals.*')"
                            wire:navigate>
                            Approval Inbox
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="document-text"
                            :href="route('requests.index')"
                            :current="request()->routeIs('requests.*')"
                            wire:navigate>
                            Pengajuan
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif

                {{-- ── Pimpinan ───────────────────────────────────────── --}}
                @if(auth()->user()->hasRole('pimpinan'))
                    <flux:sidebar.group heading="Pimpinan">
                        <flux:sidebar.item icon="home"
                            :href="route('pimpinan.dashboard')"
                            :current="request()->routeIs('pimpinan.dashboard')"
                            wire:navigate>
                            Dashboard
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="clipboard-document-check"
                            :href="route('approvals.index')"
                            :current="request()->routeIs('approvals.*')"
                            wire:navigate>
                            Approval Inbox
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="document-text"
                            :href="route('requests.index')"
                            :current="request()->routeIs('requests.*')"
                            wire:navigate>
                            Pengajuan
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif

                {{-- ── Requester ──────────────────────────────────────── --}}
                @if(auth()->user()->hasRole('requester'))
                    <flux:sidebar.group heading="Divisi">
                        <flux:sidebar.item icon="home"
                            :href="route('requester.requester-dashboard')"
                            :current="request()->routeIs('requester.*')"
                            wire:navigate>
                            Dashboard
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="document-text"
                            :href="route('requests.index')"
                            :current="request()->routeIs('requests.index')"
                            wire:navigate>
                            Pengajuan Saya
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="plus-circle"
                            :href="route('requests.create')"
                            :current="request()->routeIs('requests.create')"
                            wire:navigate>
                            Buat Pengajuan
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif

            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="cog-6-tooth"
                    :href="route('profile.edit')"
                    wire:navigate>
                    Pengaturan
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" />
        </flux:sidebar>

        {{-- Mobile header --}}
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
            <flux:spacer />
            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />
                <flux:menu>
                    <div class="flex items-center gap-2 px-3 py-2 text-sm">
                        <div>
                            <div class="font-medium">{{ auth()->user()->name }}</div>
                            <div class="text-zinc-500 text-xs">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <flux:menu.separator />
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                        Pengaturan
                    </flux:menu.item>
                    <flux:menu.separator />
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer">
                            Keluar
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
