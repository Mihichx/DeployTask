@props([
    'eventName' => 'task-drawer',
    'maxWidth' => 'max-w-2xl',
])

<div 
    wire:ignore.self
    x-data="{ open: false }"
    @open-{{ $eventName }}.window="open = true"
    @close-{{ $eventName }}.window="open = false"
    @keydown.escape.window="open = false"
    :class="open ? 'pointer-events-auto' : 'pointer-events-none'"
    class="fixed inset-0 z-50 overflow-hidden"
>
    <!-- Затемнение -->
    <div 
        x-show="open"
        x-cloak
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="fixed inset-0 bg-black/75"
    ></div>

    <!-- Выезжающая панель -->
    <div class="fixed inset-y-0 right-0 flex max-w-full pl-10 pointer-events-none">
        <div 
            x-show="open"
            x-cloak
            x-transition:enter="transform transition ease-out duration-200"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transform transition ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="pointer-events-auto w-screen {{ $maxWidth }} will-change-transform border-l border-zinc-800 bg-[#121215] text-zinc-200 flex flex-col"
        >
            {{ $slot }}
        </div>
    </div>
</div>
