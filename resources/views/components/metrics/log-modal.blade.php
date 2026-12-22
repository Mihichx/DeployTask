<div x-data class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-xs">
    <div @click.outside="$wire.showLogModal = false"
         @keydown.escape.window="$wire.showLogModal = false"
         class="w-full max-w-md space-y-4 rounded-xl border border-zinc-800 bg-zinc-900 p-5 shadow-2xl">
        
        <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
            <h3 class="text-sm font-semibold text-white">Записать время (Метрика)</h3>
            <button type="button" @click="$wire.showLogModal = false" class="text-zinc-500 hover:text-white">✕</button>
        </div>

        <form wire:submit.prevent class="space-y-3">
            <div>
                <label class="mb-1 block text-xs text-zinc-400">Задача</label>
                <select class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-3 py-2 text-xs text-zinc-200 focus:border-zinc-600 focus:outline-none">
                    <option>Настроить Docker и Sail</option>
                    <option>Сверстать страницу команд</option>
                    <option>Интеграция Livewire фильтров</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-xs text-zinc-400">Затраченное время (в минутах или часах)</label>
                <x-ui.input type="text" name="duration" placeholder="Например: 90 или 1ч 30м" class="w-full font-mono" />
            </div>

            <div>
                <label class="mb-1 block text-xs text-zinc-400">Что было сделано (описание)</label>
                <textarea rows="3" placeholder="Кратко опишите результат..."
                    class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-3 py-2 text-xs text-zinc-200 placeholder-zinc-500 focus:border-zinc-600 focus:outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="$wire.showLogModal = false"
                    class="rounded-lg px-3 py-1.5 text-xs text-zinc-400 hover:text-white">
                    Отмена
                </button>
                <x-ui.button type="submit">
                    Сохранить
                </x-ui.button>
            </div>
        </form>
    </div>
</div>
