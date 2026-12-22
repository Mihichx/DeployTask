<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-xs">
    <div @click.outside="$wire.showCreateModal = false" @keydown.escape.window="$wire.showCreateModal = false"
        class="w-full max-w-md space-y-4 rounded-xl border border-zinc-800 bg-zinc-900 p-5 shadow-2xl">
        <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
            <h3 class="text-sm font-semibold text-white">Новая команда</h3>
            <button type="button" @click="$wire.showCreateModal = false" class="text-zinc-500 hover:text-white">✕</button>
        </div>

        <form wire:submit.prevent class="space-y-4">
            <div>
                <label class="mb-1 block text-xs text-zinc-400">Название команды</label>
                <x-ui.input type="text" name="newTeamName" placeholder="Backend Разработка" class="w-full" />
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="$wire.showCreateModal = false"
                    class="rounded-lg px-3 py-1.5 text-xs text-zinc-400 hover:text-white">
                    Отмена
                </button>
                <x-ui.button type="submit">
                    Создать
                </x-ui.button>
            </div>
        </form>
    </div>
</div>
