@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand {{ $attributes }}>
        <x-slot name="logo">
            <div class="flex size-8 items-center justify-center rounded-lg bg-white/20">
                <x-app-logo-icon class="size-5 fill-current text-white" />
            </div>
        </x-slot>
        <span class="font-semibold text-white tracking-tight">SPK SDM</span>
    </flux:sidebar.brand>
@else
    <a {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}>
        <div class="flex size-8 items-center justify-center rounded-lg bg-[#123b68]">
            <x-app-logo-icon class="size-5 fill-current text-white" />
        </div>
        <span class="font-semibold text-[#123b68] text-sm tracking-tight">SPK SDM</span>
    </a>
@endif
