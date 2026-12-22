<?php

use Livewire\Component;

new class extends Component {
    public bool $showCreateModal = false;
    public bool $showInviteModal = false;
    public bool $showJoinModal = false;
};
?>

<div class="space-y-5">
    {{-- Шапка --}}
    <div data-focus-hide class="flex flex-wrap items-center justify-between gap-4 border-b border-zinc-800 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Команды</h1>
            <p class="text-xs text-zinc-400">Управление рабочими пространствами и составом участников</p>
        </div>

        <div class="flex items-center gap-2">
            <x-ui.input type="text" name="search" placeholder="Поиск команды..." />
            <x-ui.button type="button" @click="$wire.showCreateModal = true">+ Создать</x-ui.button>
            <button type="button" @click="$wire.showJoinModal = true" class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-xs font-medium text-zinc-200 hover:bg-zinc-700">Войти по коду</button>
        </div>
    </div>

    {{-- Сетка карточек команд --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        <x-teams.team-card name="Backend Разработка" owner="Иван Владе..." :active-tasks="7" :members-count="4" :active="true" />
        <x-teams.team-card name="Frontend & UI" owner="Анна Смирнова" :active-tasks="4" :members-count="3" />
        <x-teams.team-card name="DevOps & QA" owner="Алексей Петров" :active-tasks="2" :members-count="2" />
    </div>

    {{-- Детали выбранной команды --}}
    <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-3">
        {{-- Список участников --}}
        <div class="space-y-4 rounded-xl border border-zinc-800 bg-zinc-900/60 p-4 lg:col-span-2">
            <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                    <h2 class="text-sm font-semibold text-white">Backend Разработка</h2>
                    <span class="rounded-full bg-zinc-800 px-2 py-0.5 text-xs text-zinc-400">4</span>
                </div>

                <button type="button" @click="$wire.showInviteModal = true"
                    class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-medium text-zinc-200 transition-colors hover:bg-zinc-700 hover:text-white">
                    + Пригласить
                </button>
            </div>

            <div class="divide-y divide-zinc-800/70">
                <x-teams.member-row name="Иван Владе..."/>
                <x-teams.member-row name="Алексей"/>
                <x-teams.member-row name="Анна"/>
                <x-teams.member-row name="Марк"/>
            </div>
        </div>

        {{-- Сводка команды --}}
        <div class="space-y-4 rounded-xl border border-zinc-800 bg-zinc-900/60 p-4">
            <div>
                <h3 class="text-sm font-semibold text-white">Детали команды</h3>
                <p class="mt-1 text-xs text-zinc-400">
                    Владелец: <span class="text-zinc-200">Иван Владе...</span>
                </p>
            </div>

            <div class="rounded-lg border border-zinc-800 bg-zinc-950 p-2.5">
                <div class="text-[10px] uppercase tracking-wider text-zinc-500">Код приглашения</div>
                <div class="mt-0.5 select-all font-mono text-xs font-semibold text-zinc-200">
                    BACK8492
                </div>
            </div>

            <div class="space-y-2 border-t border-zinc-800 pt-3 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-zinc-400">Всего задач</span>
                    <span class="font-medium text-white">9</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-zinc-400">Выполнено</span>
                    <span class="font-medium text-emerald-400">2</span>
                </div>
            </div>

            <div class="border-t border-zinc-800 pt-3">
                <a href="/" wire:navigate
                    class="block w-full rounded-lg bg-zinc-800 py-2 text-center text-xs font-medium text-zinc-200 transition-colors hover:bg-zinc-700 hover:text-white">
                    Открыть доску задач →
                </a>
            </div>
        </div>
    </div>

    <div x-show="$wire.showCreateModal" x-cloak>
        <x-teams.modal.create-modal />
    </div>

    <div x-show="$wire.showInviteModal" x-cloak>
        <x-teams.modal.invite-modal />
    </div>

    <div x-show="$wire.showJoinModal" x-cloak>
        <x-teams.modal.join-modal />
    </div>
</div>
