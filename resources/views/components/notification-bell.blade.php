@php
    $unreadCount = auth()->check()
        ? auth()->user()->unreadNotifications()->count()
        : 0;
@endphp

<div class="relative">
    <a href="{{ route('profile.edit') }}" wire:navigate
       class="flex size-9 items-center justify-center rounded-lg text-[#66758a] hover:bg-[#f6f8fb] hover:text-[#243447] transition-colors">
        <flux:icon name="bell" class="size-5" />
    </a>
    @if($unreadCount > 0)
        <span class="absolute -top-0.5 -right-0.5 flex size-4 items-center justify-center rounded-full bg-[#2878a8] text-[10px] font-bold text-white leading-none">
            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
        </span>
    @endif
</div>
