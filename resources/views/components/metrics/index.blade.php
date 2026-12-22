<?php

use Livewire\Component;

new class extends Component {
    public bool $showLogModal = false;
    public string $period = 'week'; // today | week | month
};
?>

<div class="space-y-5">
    {{-- Шапка в стиле Доски задач и Команд --}}
    <div data-focus-hide class="flex flex-wrap items-center justify-between gap-4 border-b border-zinc-800 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Метрики и время</h1>
            <p class="text-xs text-zinc-400">Учёт трудозатрат по задачам и активность команды</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            {{-- Переключатель периода --}}
            <div class="flex rounded-lg border border-zinc-800 bg-zinc-900 p-0.5 text-xs">
                <button type="button" @click="$wire.period = 'today'"
                    :class="$wire.period === 'today' ? 'bg-zinc-800 text-white' : 'text-zinc-400 hover:text-zinc-200'"
                    class="rounded-md px-2.5 py-1 transition">
                    Сегодня
                </button>
                <button type="button" @click="$wire.period = 'week'"
                    :class="$wire.period === 'week' ? 'bg-zinc-800 text-white' : 'text-zinc-400 hover:text-zinc-200'"
                    class="rounded-md px-2.5 py-1 transition">
                    Неделя
                </button>
                <button type="button" @click="$wire.period = 'month'"
                    :class="$wire.period === 'month' ? 'bg-zinc-800 text-white' : 'text-zinc-400 hover:text-zinc-200'"
                    class="rounded-md px-2.5 py-1 transition">
                    Месяц
                </button>
            </div>

            <x-ui.button type="button" @click="$wire.showLogModal = true">
                + Записать время
            </x-ui.button>
        </div>
    </div>

    {{-- Верхний ряд KPI-карточек --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-metrics.stat-card label="Всего списано" value="38 ч 45 м" subtext="За выбранный период" />
        <x-metrics.stat-card label="Закрыто задач" value="14" subtext="Из 19 запланированных" accent="text-emerald-400" />
        <x-metrics.stat-card label="Story Points" value="26 SP" subtext="Средняя скорость команды" accent="text-amber-400" />
        <x-metrics.stat-card label="Записей в логе" value="23" subtext="Последняя 15 мин назад" accent="text-rose-400" />
    </div>

    {{-- Основной контент: Журнал метрик + Сводка по участникам --}}
    <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-3">
        {{-- Левая часть (2 колонки): Журнал записей из таблицы metrics --}}
        <div class="space-y-4 rounded-xl border border-zinc-800 bg-zinc-900/60 p-4 lg:col-span-2">
            <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                    <h2 class="text-sm font-semibold text-white">Журнал трудозатрат</h2>
                    <span class="rounded-full bg-zinc-800 px-2 py-0.5 text-xs text-zinc-400">23</span>
                </div>

                <x-ui.input type="text" name="searchMetric" placeholder="Фильтр по задаче или автору..." class="w-48 sm:w-60" />
            </div>

            <div class="divide-y divide-zinc-800/70">
                <x-metrics.metric-row 
                    user-name="Иван Владе..." 
                    task-title="Настроить Docker и Sail" 
                    description="Поднял контейнеры, настроил PostgreSQL и генерацию ide-helper." 
                    duration="2 ч 15 м" 
                    date="Сегодня, 14:20" 
                />
                <x-metrics.metric-row 
                    user-name="Алексей" 
                    task-title="Драг-н-дроп на канбан доске" 
                    description="Добавил асинхронное перемещение карточек между статусами и проверку исполнителя." 
                    duration="3 ч 40 м" 
                    date="Сегодня, 11:05" 
                />
                <x-metrics.metric-row 
                    user-name="Анна" 
                    task-title="UI-компоненты модалок и дропдаунов" 
                    description="Сверстала выпадающий список выбора команды с анимацией Alpine.js." 
                    duration="1 ч 50 м" 
                    date="Вчера, 18:30" 
                />
            </div>
        </div>

        {{-- Правая часть (1 колонка): Вклад участников --}}
        <div class="space-y-4 rounded-xl border border-zinc-800 bg-zinc-900/60 p-4">
            <div class="border-b border-zinc-800 pb-3">
                <h3 class="text-sm font-semibold text-white">Активность участников</h3>
                <p class="mt-0.5 text-xs text-zinc-400">Распределение времени по команде</p>
            </div>

            <div class="space-y-3.5 text-xs">
                {{-- Участник 1 --}}
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="font-medium text-zinc-200">Иван Владе...</span>
                        <span class="font-mono text-zinc-400">16 ч 30 м (43%)</span>
                    </div>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-zinc-800">
                        <div class="h-full rounded-full bg-[#e85d4a]" style="width: 43%"></div>
                    </div>
                </div>

                {{-- Участник 2 --}}
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="font-medium text-zinc-200">Алексей</span>
                        <span class="font-mono text-zinc-400">13 ч 15 м (34%)</span>
                    </div>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-zinc-800">
                        <div class="h-full rounded-full bg-amber-500" style="width: 34%"></div>
                    </div>
                </div>

                {{-- Участник 3 --}}
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="font-medium text-zinc-200">Анна</span>
                        <span class="font-mono text-zinc-400">9 ч 00 м (23%)</span>
                    </div>
                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-zinc-800">
                        <div class="h-full rounded-full bg-emerald-500" style="width: 23%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Модалка записи времени --}}
    <div x-show="$wire.showLogModal" x-cloak>
        <x-metrics.log-modal />
    </div>
</div>
