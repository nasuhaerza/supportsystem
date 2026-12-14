@props([
    'icon'   => 'chart-bar',
    'label'  => '',
    'value'  => '0',
    'color'  => 'blue',  // blue | green | amber | red | purple | zinc
    'href'   => null,
])

@php
    $colors = [
        'blue'   => ['bg' => 'bg-[#eaf3f9]', 'icon' => 'text-[#2878a8]'],
        'green'  => ['bg' => 'bg-[#eaf6ee]', 'icon' => 'text-[#25834b]'],
        'amber'  => ['bg' => 'bg-amber-50',  'icon' => 'text-amber-600'],
        'red'    => ['bg' => 'bg-red-50',    'icon' => 'text-red-600'],
        'purple' => ['bg' => 'bg-purple-50', 'icon' => 'text-purple-600'],
        'zinc'   => ['bg' => 'bg-zinc-100',  'icon' => 'text-zinc-500'],
        'orange' => ['bg' => 'bg-orange-50', 'icon' => 'text-orange-600'],
        'indigo' => ['bg' => 'bg-indigo-50', 'icon' => 'text-indigo-600'],
    ];
    $c = $colors[$color] ?? $colors['blue'];
@endphp

<div class="stat-card flex items-center gap-4 {{ $href ? 'hover:shadow-md hover:-translate-y-0.5 transition-all duration-150 cursor-pointer' : '' }}">
    @if($href)
        <a href="{{ $href }}" wire:navigate class="absolute inset-0 z-10 rounded-xl"></a>
    @endif
    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl {{ $c['bg'] }}">
        <flux:icon :name="$icon" class="size-5 {{ $c['icon'] }}" />
    </div>
    <div class="min-w-0">
        <div class="text-2xl font-bold text-[#243447] leading-tight">{{ $value }}</div>
        <div class="text-xs text-[#66758a] mt-0.5 leading-tight">{{ $label }}</div>
    </div>
</div>
