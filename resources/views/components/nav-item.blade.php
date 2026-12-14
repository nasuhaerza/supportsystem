@props([
    'icon'   => null,
    'href'   => '#',
    'active' => false,
])

@php
    $base   = 'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-all duration-150 group';
    $active = $active
        ? 'bg-white/20 text-white shadow-sm'
        : 'text-white/70 hover:bg-white/10 hover:text-white';
@endphp

<a href="{{ $href }}" wire:navigate
   class="{{ $base }} {{ $active }}">
    @if($icon)
        <flux:icon :name="$icon"
            class="size-4 shrink-0 {{ $active ? 'text-white' : 'text-white/50 group-hover:text-white/80' }}" />
    @endif
    <span class="flex-1 truncate">{{ $slot }}</span>
</a>
