<?php

namespace App\Services;

use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Support\Collection;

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
        return TaskStatus::orderBy("id")->get();
    }

    public function getTeams(?User $user): Collection
    {
        if (!$user) {
            return collect();
        }

        return $user->teams()->orderBy("teams.id")->get();
    }
}
