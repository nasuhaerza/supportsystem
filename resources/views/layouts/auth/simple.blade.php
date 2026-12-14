<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#f6f8fb] antialiased flex flex-col items-center justify-center px-4 py-10">
        {{-- Logo --}}
        <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2 mb-8">
            <div class="flex size-9 items-center justify-center rounded-xl bg-[#123b68]">
                <x-app-logo-icon class="size-5 fill-current text-white" />
            </div>
            <div>
                <div class="text-sm font-bold text-[#123b68]">SPK SDM</div>
                <div class="text-[10px] text-[#66758a]">Universitas Dian Nusantara</div>
            </div>
        </a>

        <div class="w-full max-w-sm">
            {{ $slot }}
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
