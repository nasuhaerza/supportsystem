@props([
    'status' => null, // enum with badgeColor() and label() methods
    'size'   => 'sm', // sm | md
])

@php
    if (is_string($status)) {
        $label = $status;
        $color = 'zinc';
    } else {
        $label = method_exists($status, 'label') ? $status->label() : (string) $status;
        $color = method_exists($status, 'badgeColor') ? $status->badgeColor() : 'zinc';
    }

    $classes = match($color) {
        'green', 'emerald' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
        'red'              => 'bg-red-50 text-red-700 border border-red-200',
        'yellow', 'amber'  => 'bg-amber-50 text-amber-700 border border-amber-200',
        'orange'           => 'bg-orange-50 text-orange-700 border border-orange-200',
        'blue'             => 'bg-[#eaf3f9] text-[#1d5f91] border border-[#a9cde9]',
        'purple'           => 'bg-purple-50 text-purple-700 border border-purple-200',
        'indigo'           => 'bg-indigo-50 text-indigo-700 border border-indigo-200',
        'cyan'             => 'bg-cyan-50 text-cyan-700 border border-cyan-200',
        default            => 'bg-zinc-100 text-zinc-600 border border-zinc-200',
    };

    $sizeClass = $size === 'md'
        ? 'px-3 py-1 text-xs'
        : 'px-2.5 py-0.5 text-[11px]';
@endphp

<span {{ $attributes->merge([
    'class' => "inline-flex items-center gap-1 rounded-full font-medium leading-none {$classes} {$sizeClass}"
]) }}>
    {{ $label }}
</span>
