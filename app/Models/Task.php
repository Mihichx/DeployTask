<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property int|null $story_points
 * @property \Illuminate\Support\Carbon|null $deadline
 * @property int $created_by
 * @property int|null $parent_id
 * @property int|null $team_id
 * @property int|null $task_priority_id
 * @property int|null $task_status_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $closed_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $assignees
 * @property-read int|null $assignees_count
 * @property-read \App\Models\User $creator
 * @property-read Task|null $parent
 * @property-read \App\Models\TaskPriority|null $priority
 * @property-read \App\Models\TaskStatus|null $status
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Task> $subtasks
 * @property-read int|null $subtasks_count
 * @property-read \App\Models\Team|null $team
 * @method static Builder<static>|Task forWorkspace(?int $teamId, ?int $userId)
 * @method static Builder<static>|Task newModelQuery()
 * @method static Builder<static>|Task newQuery()
 * @method static Builder<static>|Task orderForUser(?int $teamId, ?int $userId)
 * @method static Builder<static>|Task query()
 * @method static Builder<static>|Task root()
 * @method static Builder<static>|Task whereClosedAt($value)
 * @method static Builder<static>|Task whereCreatedAt($value)
 * @method static Builder<static>|Task whereCreatedBy($value)
 * @method static Builder<static>|Task whereDeadline($value)
 * @method static Builder<static>|Task whereDescription($value)
 * @method static Builder<static>|Task whereId($value)
 * @method static Builder<static>|Task whereName($value)
 * @method static Builder<static>|Task whereParentId($value)
 * @method static Builder<static>|Task whereStoryPoints($value)
 * @method static Builder<static>|Task whereTaskPriorityId($value)
 * @method static Builder<static>|Task whereTaskStatusId($value)
 * @method static Builder<static>|Task whereTeamId($value)
 * @method static Builder<static>|Task whereUpdatedAt($value)
 * @method static Builder<static>|Task withBoardDetails()
 * @mixin \Eloquent
 */
#[Fillable([
    "name",
    "description",
    "story_points",
    "deadline",
    "created_by",
    "parent_id",
    "team_id",
    "task_priority_id",
    "task_status_id",
    "closed_at",
])]
class Task extends Model
{
    protected function casts(): array
    {
        return [
            "deadline" => "datetime",
            "closed_at" => "datetime",
        ];
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, "team_id");
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(TaskStatus::class, "task_status_id");
    }

    public function priority(): BelongsTo
    {
        return $this->belongsTo(TaskPriority::class, "task_priority_id");
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, "created_by");
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Task::class, "parent_id");
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Task::class, "parent_id");
    }

    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, "task_user")->withTimestamps();
    }

    // 1. Только корневые задачи
    public function scopeRoot(Builder $query): Builder
    {
        return $query->whereNull("parent_id");
    }

    // 2. Контекст: задачи команды или личные задачи пользователя
    public function scopeForWorkspace(
        Builder $query,
        ?int $teamId,
        ?int $userId,
    ): Builder {
        return $query->when(
            $teamId,
            fn(Builder $q) => $q->where("team_id", $teamId),
            fn(Builder $q) => $q
                ->whereNull("team_id")
                ->where("created_by", $userId),
        );
    }

    // 3. Подгрузка связей и счетчиков для списка/карточки
    public function scopeWithBoardDetails(Builder $query): Builder
    {
        return $query
            ->with([
                "priority:id,name,color",
                "creator:id,name",
                "assignees:id,name",
            ])
            ->withCount([
                "subtasks",
                "subtasks as completed_subtasks_count" => fn(
                    Builder $q,
                ) => $q->whereNotNull("closed_at"),
            ]);
    }

    // 4. Сортировка: сначала задачи юзера (для команд), потом по приоритету и дате
    public function scopeOrderForUser(
        Builder $query,
        ?int $teamId,
        ?int $userId,
    ) {
        return $query
            ->when($teamId && $userId, function (Builder $q) use ($userId) {
                $q->orderByRaw(
                    "EXISTS (SELECT 1 FROM task_user WHERE task_user.task_id = tasks.id AND task_user.user_id = ?) DESC",
                    [$userId],
                );
            })
            ->orderByRaw("task_priority_id DESC NULLS LAST")
            ->latest("id");
    }
}
