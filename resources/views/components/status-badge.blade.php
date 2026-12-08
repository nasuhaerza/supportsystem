@props([
    'status' => null, // App\Enums\RequestStatus
])

@php
    $color = match($status->badgeColor()) {
        'green'  => 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
        'red'    => 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
        'yellow' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300',
        'orange' => 'bg-orange-100 text-orange-700 dark:bg-orange-900 dark:text-orange-300',
        default  => 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-300',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {$color}"]) }}>
    {{ $status->label() }}
</span>
