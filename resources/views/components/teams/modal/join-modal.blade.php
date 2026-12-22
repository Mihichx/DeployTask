<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-xs">
    <div @click.outside="$wire.showJoinModal = false" @keydown.escape.window="$wire.showJoinModal = false"
        class="w-full max-w-sm space-y-4 rounded-xl border border-zinc-800 bg-zinc-900 p-5 shadow-2xl">
        <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
            <h3 class="text-sm font-semibold text-white">Вступить в команду</h3>
            <button type="button" @click="$wire.showJoinModal = false" class="text-zinc-500 hover:text-white">✕</button>
        </div>

        <form wire:submit.prevent class="space-y-4">
            <div>
                <label class="mb-1 block text-xs text-zinc-400">Код приглашения</label>
                <x-ui.input type="text" name="inviteCode" placeholder="Например: BACK8492" class="w-full font-mono"/>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="$wire.showJoinModal = false"
                    class="rounded-lg px-3 py-1.5 text-xs text-zinc-400 hover:text-white">
                    Отмена
                </button>
                <x-ui.button type="submit">
                    Вступить
                </x-ui.button>
            </div>
        </form>
    </div>
</div>
