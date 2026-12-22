@props([
    'userName' => 'Иван Иванов',
    'taskTitle' => 'Настроить Docker и Sail',
    'description' => 'Поднял контейнеры и настроил окружение для разработки',
    'duration' => '2 ч 15 м',
    'date' => 'Сегодня, 14:20',
])

<div class="flex flex-col justify-between gap-3 py-3.5 first:pt-0 last:pb-0 sm:flex-row sm:items-center">
    <div class="flex items-start gap-3 min-w-0">
        {{-- Аватар автора метрики (user_id) --}}
        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#e85d4a] text-xs font-bold text-white">
            {{ mb_substr($userName, 0, 1) }}
        </div>

        <div class="min-w-0 space-y-0.5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-medium text-zinc-100">{{ $userName }}</span>
                <span class="text-zinc-600">•</span>
                <span class="truncate text-xs font-medium text-rose-400">{{ $taskTitle }}</span>
            </div>

            {{-- Описание работы (metrics.description) --}}
            <p class="text-xs text-zinc-400 line-clamp-2">
                {{ $description ?: 'Без комментария' }}
            </p>
        </div>
    </div>

    <div class="flex shrink-0 items-center justify-between gap-4 sm:justify-end">
        <span class="text-[11px] text-zinc-500">{{ $date }}</span>

        {{-- Затраченное время (metrics.duration) --}}
        <span class="rounded border border-zinc-700 bg-zinc-800 px-2.5 py-1 font-mono text-xs font-medium text-zinc-200">
            {{ $duration }}
        </span>
    </div>
</div>
