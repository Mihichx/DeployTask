@props(['subtasks' => collect()])

@php
    $completedCount = $subtasks->whereNotNull('closed_at')->count();
@endphp

<div class="border-t border-zinc-800/80 pt-5">
    <div class="flex items-center justify-between mb-3">
        <label class="text-xs font-medium text-zinc-400">Подзадачи</label>
        @if($subtasks->isNotEmpty())
            <span class="text-xs text-zinc-500">
                {{ $completedCount }} / {{ $subtasks->count() }} выполнено
            </span>
        @endif
    </div>

    <div class="space-y-2 mb-3">
        @foreach($subtasks as $subtask)
            <div class="flex items-center justify-between rounded-lg border border-zinc-800/60 bg-zinc-900/40 px-3 py-2">
                <label class="flex items-center gap-2.5 cursor-pointer flex-1">
                    <input 
                        type="checkbox" 
                        wire:click="toggleSubtask({{ $subtask->id }})"
                        @checked($subtask->closed_at !== null)
                        class="rounded border-zinc-700 bg-zinc-800 text-red-600 focus:ring-0"
                    >
                    <span @class([
                        'text-sm transition',
                        'text-zinc-500 line-through' => $subtask->closed_at !== null,
                        'text-zinc-200' => $subtask->closed_at === null,
                    ])>
                        {{ $subtask->name }}
                    </span>
                </label>
                <button 
                    type="button" 
                    wire:click="deleteSubtask({{ $subtask->id }})"
                    class="text-zinc-600 hover:text-red-400 text-xs cursor-pointer pl-2"
                >&times;</button>
            </div>
        @endforeach
    </div>

    <!-- Быстрое добавление подзадачи -->
    <div class="flex gap-2">
        <input 
            type="text" 
            wire:model="newSubtaskTitle"
            wire:keydown.enter.prevent="addSubtask"
            placeholder="Добавить подзадачу..."
            class="flex-1 rounded-lg border border-zinc-800 bg-zinc-900 px-3 py-1.5 text-sm text-zinc-200 placeholder-zinc-600 focus:border-red-500/50 focus:outline-none"
        >
        <button 
            type="button"
            wire:click="addSubtask"
            class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-medium text-zinc-300 hover:bg-zinc-700 transition cursor-pointer"
        >
            Добавить
        </button>
    </div>
</div>
