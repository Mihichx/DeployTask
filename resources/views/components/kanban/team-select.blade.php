@props(['teams', 'selectedTeamId', 'direction' => 'down'])

@php
    $currentTeam = $teams->firstWhere('id', $selectedTeamId);
    $isUp = $direction === 'up';
@endphp

<div x-data="dropdown('{{ $direction }}')" {{ $attributes->merge(['class' => 'relative']) }}>
    <!-- Кнопка -->
    <button type="button" @click="toggle" :class="open && 'border-red-500! ring-1 ring-red-500/30'"
        @class([
            'flex items-center justify-between gap-3 rounded-lg bg-zinc-900 text-zinc-200 transition hover:border-zinc-700',
            'px-2.5 py-1.5 text-xs min-w-[170px]' => $isUp,
            'px-3.5 py-2 text-sm min-w-[210px]' => !$isUp,
        ])>
        <div class="flex items-center gap-2 truncate">
            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded bg-red-500/15 text-red-500">
                <x-icons.users class="h-3.5 w-3.5" />
            </span>
            <span class="font-medium truncate">{{ $currentTeam?->name ?? 'Выберите команду' }}</span>
        </div>

        <x-icons.chevron-down ::class="open && 'rotate-180 text-red-400!'"
            class="h-4 w-4 shrink-0 text-zinc-500 transition-transform duration-200" />
    </button>

    <!-- Меню с плавной анимацией без дёрганий -->
    <div x-show="open" @click.outside="close()" @keydown.escape.window="close()" x-cloak
        x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @class([
            'absolute left-0 z-50 w-60 rounded-xl border border-zinc-800 bg-zinc-950 p-1.5 shadow-xl shadow-black/60',
            'bottom-full mb-2 origin-bottom-left' => $isUp,
            'mt-2 origin-top-left' => !$isUp,
        ])>

        <div class="px-2.5 py-1.5 text-[11px] font-medium uppercase tracking-wider text-zinc-500">
            Команды проекта
        </div>

        <div class="max-h-60 space-y-0.5 overflow-y-auto custom-scrollbar">
            @foreach ($teams as $team)
                @php $isSelected = $team->id === $selectedTeamId; @endphp

                <button type="button" wire:key="dropdown-team-{{ $direction }}-{{ $team->id }}"
                    @click="close(); $wire.selectTeam({{ $team->id }})" @class([
                        'flex w-full items-center justify-between rounded-lg px-2.5 py-2 text-left text-sm transition',
                        'bg-red-500/15 text-red-400 font-medium' => $isSelected,
                        'text-zinc-300 hover:bg-zinc-900 hover:text-white' => !$isSelected,
                    ])>
                    <span class="truncate">{{ $team->name }}</span>

                    @if ($isSelected)
                        <x-icons.check class="h-4 w-4 shrink-0 text-red-500" />
                    @endif
                </button>
            @endforeach
        </div>
    </div>
</div>
