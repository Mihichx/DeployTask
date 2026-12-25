@props(['assignees' => []])

<div>
    <div class="flex items-center justify-between mb-2">
        <label class="text-xs font-medium text-zinc-500">Исполнители</label>
        <div class="flex items-center gap-3">
            <button 
                type="button" 
                wire:click="assignToMe"
                class="text-xs text-emerald-400 hover:text-emerald-300 transition cursor-pointer"
            >
                Взять себе
            </button>
            <button 
                type="button" 
                class="text-xs text-red-400 hover:text-red-300 transition cursor-pointer"
            >
                + Назначить
            </button>
        </div>
    </div>
    
    <div class="flex flex-wrap gap-2">
        @forelse($assignees as $user)
            <div class="flex items-center gap-2 rounded-full border border-zinc-800 bg-zinc-900 py-1 pl-1.5 pr-3 text-xs text-zinc-300">
                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-[10px] font-bold text-white">
                    {{ mb_substr($user->name, 0, 1) }}
                </span>
                <span>{{ $user->name }}</span>
                <button 
                    type="button" 
                    wire:click="removeAssignee({{ $user->id }})"
                    class="ml-1 text-zinc-500 hover:text-red-400 cursor-pointer"
                >&times;</button>
            </div>
        @empty
            <span class="text-xs text-zinc-600">Никто не назначен</span>
        @endforelse
    </div>
</div>
