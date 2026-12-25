<?php

namespace App\Services;

use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\TaskPriority;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class TaskService
{
    public function getTasks(?int $userId, ?int $teamId = null): Collection
    {
        if (!$userId) {
            return collect();
        }

        return Task::query()
            ->root()
            ->forWorkspace($teamId, $userId)
            ->withBoardDetails()
            ->orderForUser($teamId, $userId)
            ->get();
    }

    public function getStatuses(): Collection
    {
        $items = Cache::remember(
            'task_statuses',
            3600,
            fn() => TaskStatus::orderBy('id')->get()->toArray(),
        );
    
        // Превращаем массив обратно в коллекцию моделей без запросов к БД
        return TaskStatus::hydrate($items);
    }
    
    public function getPriorities(): Collection
    {
        $items = Cache::remember(
            'task_priorities',
            3600,
            fn() => TaskPriority::orderBy('id')->get()->toArray(),
        );
    
        return TaskPriority::hydrate($items);
    }

    public function getTeams(?User $user): Collection
    {
        if (!$user) {
            return collect();
        }

        return $user->teams()->orderBy("teams.id")->get();
    }
}
