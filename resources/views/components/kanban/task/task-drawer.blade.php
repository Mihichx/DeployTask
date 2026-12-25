<?php

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public ?int $activeTaskId = null;
    public ?int $selectedTeamId = null;

    public array $form = [
        'name' => '',
        'description' => '',
        'task_status_id' => null,
        'task_priority_id' => null,
        'story_points' => null,
        'deadline' => null,
    ];

    #[Computed]
    public function statuses()
    {
        return app(TaskService::class)->getStatuses();
    }

    #[Computed]
    public function priorities()
    {
        return app(TaskService::class)->getPriorities();
    }

    #[Computed]
    public function activeTask(): ?Task
    {
        return $this->activeTaskId
            ? Task::with(['assignees:id,name', 'subtasks'])->find($this->activeTaskId)
            : null;
    }

    // Предзагрузка при наведении: обновляет ТОЛЬКО скрытую панель, не трогая доску!
    #[On('prefetch-task')]
    public function loadTask(int $taskId, ?int $teamId = null): void
    {
        if ($this->activeTaskId === $taskId && $this->selectedTeamId === $teamId) {
            return;
        }

        $this->selectedTeamId = $teamId;
        $this->activeTaskId = $taskId;
        $task = $this->activeTask;

        if (!$task) {
            $this->activeTaskId = null;
            return;
        }

        if ($this->selectedTeamId !== null && (int) $task->team_id !== (int) $this->selectedTeamId) {
            $this->activeTaskId = null;
            return;
        }

        if ($this->selectedTeamId === null && ($task->team_id !== null || (int) $task->created_by !== (int) Auth::id())) {
            $this->activeTaskId = null;
            return;
        }

        $this->form = [
            'name' => $task->name,
            'description' => $task->description,
            'task_status_id' => $task->task_status_id,
            'task_priority_id' => $task->task_priority_id,
            'story_points' => $task->story_points,
            'deadline' => $task->deadline?->format('Y-m-d\TH:i'),
        ];
    }

    #[On('create-task')]
    public function createTask(?int $teamId = null): void
    {
        $this->selectedTeamId = $teamId;
        $this->activeTaskId = null;
        $this->form = [
            'name' => '',
            'description' => '',
            'task_status_id' => $this->statuses->first()?->id ?? 1,
            'task_priority_id' => null,
            'story_points' => null,
            'deadline' => null,
        ];
    }

    #[On('task-moved')]
    public function syncMovedStatus(int $taskId, int $newStatusId): void
    {
        if ($this->activeTaskId === $taskId) {
            $this->form['task_status_id'] = $newStatusId;
        }
    }
};
?>

<x-ui.slide-over event-name="task-drawer">
    {{-- Круговая загрузка на время получения данных задачи --}}
    <div wire:loading.flex wire:target="loadTask, createTask" class="relative flex-1 flex-col items-center justify-center">
        <button 
            type="button" 
            @click="open = false"
            class="absolute top-4 right-6 rounded-lg p-1.5 text-zinc-400 hover:bg-zinc-800 hover:text-white transition cursor-pointer"
        >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="flex flex-col items-center gap-3">
            <svg class="h-8 w-8 animate-spin text-red-500" xmlns="http://w3.org" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-xs font-medium text-zinc-500">Загрузка задачи...</span>
        </div>
    </div>

    {{-- Основной контент панели --}}
    <div wire:loading.remove wire:target="loadTask, createTask" class="flex-1 flex flex-col overflow-hidden">
        <!-- Шапка -->
        <div class="flex items-center justify-between border-b border-zinc-800/80 px-6 py-4">
            <div class="flex items-center gap-3">
                <span class="rounded bg-zinc-800 px-2 py-0.5 text-xs font-mono text-zinc-400">
                    {{ $this->activeTask ? '#' . $this->activeTask->id : 'Новая задача' }}
                </span>
            </div>

            <button 
                type="button" 
                @click="open = false"
                class="rounded-lg p-1.5 text-zinc-400 hover:bg-zinc-800 hover:text-white transition cursor-pointer"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Тело формы -->
        <form wire:key="task-form-{{ $this->activeTask?->id ?? 'new' }}" wire:submit="saveTask" class="flex-1 flex flex-col overflow-hidden">
            <div class="flex-1 overflow-y-auto px-6 py-6 space-y-6">
                
                <!-- Название -->
                <input 
                    type="text" 
                    wire:model="form.name"
                    placeholder="Название задачи..."
                    class="w-full bg-transparent text-xl font-semibold text-white placeholder-zinc-600 focus:outline-none"
                >

                <!-- Сетка параметров -->
                <div class="grid grid-cols-2 gap-4 rounded-xl border border-zinc-800/80 bg-zinc-900/40 p-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-500 mb-1.5">Статус</label>
                        <select wire:model="form.task_status_id" class="w-full rounded-lg border border-zinc-800 bg-zinc-900 px-3 py-2 text-sm text-zinc-200 focus:border-red-500/50 focus:outline-none">
                            @foreach($this->statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-500 mb-1.5">Приоритет</label>
                        <select wire:model="form.task_priority_id" class="w-full rounded-lg border border-zinc-800 bg-zinc-900 px-3 py-2 text-sm text-zinc-200 focus:border-red-500/50 focus:outline-none">
                            <option value="">Без приоритета</option>
                            @foreach($this->priorities as $priority)
                                <option value="{{ $priority->id }}">{{ $priority->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-500 mb-1.5">Story Points</label>
                        <input type="number" wire:model="form.story_points" placeholder="0" class="w-full rounded-lg border border-zinc-800 bg-zinc-900 px-3 py-2 text-sm text-zinc-200 placeholder-zinc-600 focus:border-red-500/50 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-500 mb-1.5">Дедлайн</label>
                        <input type="datetime-local" wire:model="form.deadline" class="w-full rounded-lg border border-zinc-800 bg-zinc-900 px-3 py-2 text-sm text-zinc-200 focus:border-red-500/50 focus:outline-none scheme-dark">
                    </div>
                </div>

                <!-- Описание -->
                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-2">Описание</label>
                    <textarea wire:model="form.description" rows="4" placeholder="Подробности задачи..." class="w-full rounded-xl border border-zinc-800 bg-zinc-900/60 p-3.5 text-sm text-zinc-200 placeholder-zinc-600 focus:border-red-500/50 focus:outline-none resize-none"></textarea>
                </div>

                <!-- Декомпозированные блоки -->
                <x-kanban.task.task-assignees :assignees="$this->activeTask?->assignees ?? []" />

                @if($this->activeTask)
                    <x-kanban.task.task-subtasks :subtasks="$this->activeTask->subtasks" />
                @endif
            </div>

            <!-- Подвал с кнопками -->
            <div class="flex items-center justify-end gap-3 border-t border-zinc-800/80 bg-zinc-900/50 px-6 py-4">
                <button type="button" @click="open = false" class="rounded-lg px-4 py-2 text-sm font-medium text-zinc-400 hover:text-white transition cursor-pointer">
                    Отмена
                </button>
                <button type="submit" class="rounded-lg bg-red-600 px-5 py-2 text-sm font-medium text-white hover:bg-red-500 transition cursor-pointer">
                    Сохранить
                </button>
            </div>
        </form>
    </div>
</x-ui.slide-over>