@props([
    'title'       => '',
    'description' => null,
    'breadcrumbs' => [], // array of ['label' => '', 'href' => ''] — last item has no href
])

<div class="mb-6">
    {{-- Breadcrumb --}}
    @if(count($breadcrumbs))
        <nav class="mb-2 flex items-center gap-1 text-xs text-[#94a3b8]">
            @foreach($breadcrumbs as $i => $crumb)
                @if($i > 0)
                    <span class="text-[#d4d4d4]">/</span>
                @endif
                @if(isset($crumb['href']))
                    <a href="{{ $crumb['href'] }}" wire:navigate
                       class="hover:text-[#243447] transition-colors">{{ $crumb['label'] }}</a>
                @else
                    <span class="text-[#66758a] font-medium">{{ $crumb['label'] }}</span>
                @endif
            @endforeach
        </nav>
    @endif

    {{-- Title row --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#243447] tracking-tight leading-tight">{{ $title }}</h1>
            @if($description)
                <p class="mt-1 text-sm text-[#66758a]">{{ $description }}</p>
            @endif
        </div>
        @if($slot->isNotEmpty())
            <div class="flex items-center gap-2">{{ $slot }}</div>
        @endif
    </div>
</div>
