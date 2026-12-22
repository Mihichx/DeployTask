@props([
    'name' => 'Backend Разработка',
    'owner' => 'Иван Владе...',
    'activeTasks' => 5,
    'membersCount' => 3,
    'active' => false,
])

<div {{ $attributes->merge([
    'class' => 'cursor-pointer rounded-xl border p-4 transition-colors ' .
               ($active ? 'border-rose-500/60 bg-zinc-900' : 'border-zinc-800 bg-zinc-900/50 hover:border-zinc-700')
]) }}>
    <div class="mb-3 flex items-center justify-between gap-2">
        <div class="flex min-w-0 items-center gap-2">
            <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-rose-500"></span>
            <h3 class="truncate text-sm font-semibold text-white">{{ $name }}</h3>
        </div>

        <span class="shrink-0 rounded-full bg-zinc-800 px-2 py-0.5 text-[11px] text-zinc-400">
            {{ $activeTasks }} активных
        </span>
    </div>

    <div class="mb-4 flex items-center gap-2 text-xs text-zinc-400">
        <span>Владелец:</span>
        <span class="truncate text-zinc-300">{{ $owner }}</span>
    </div>

    <div class="flex items-center justify-between border-t border-zinc-800/80 pt-3">
        <div class="flex -space-x-1.5">
            <div class="flex h-6 w-6 items-center justify-center rounded-full border border-zinc-900 bg-zinc-800 text-[10px] font-medium text-zinc-200">И</div>
            <div class="flex h-6 w-6 items-center justify-center rounded-full border border-zinc-900 bg-zinc-800 text-[10px] font-medium text-zinc-200">А</div>
            <div class="flex h-6 w-6 items-center justify-center rounded-full border border-zinc-900 bg-zinc-800 text-[10px] font-medium text-zinc-200">М</div>
        </div>

        <span class="text-[11px] text-zinc-500">
            {{ $membersCount }} уч.
        </span>
    </div>
</div>
