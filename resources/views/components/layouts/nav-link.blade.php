@props([
    'href' => '#',
    'active' => false,
    'icon' => null,
    'navigate' => true,
    'prefetch' => true,
    'center' => false,
])

<a href="{{ $href }}"
    @if ($navigate) 
        {{ $prefetch ? 'wire:navigate.hover' : 'wire:navigate' }}
    @endif
    {{ $attributes->class([
        'flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium border transition-colors',
        'justify-center' => $center,
        'border-red-500/30 text-white' => $active,
        'border-transparent text-zinc-400 hover:bg-zinc-800/70 hover:text-white' => !$active,
    ]) }}>
    @if ($icon)
        <x-dynamic-component
            :component="'icons.' . $icon"
            @class([
                'h-4 w-4 shr-0 transition-colors',
                'text-red-500' => $active,
                'text-zinc-400 group-hover:text-white' => !$active,
            ])
        ></x-dynamic-component>
    @endif

    <span class="truncate">{{ $slot }}</span>
</a>
