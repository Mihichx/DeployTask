<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $color
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Task> $tasks
 * @property-read int|null $tasks_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority whereName($value)
 * @mixin \Eloquent
 */
#[Fillable(['name'])]
class TaskPriority extends Model
{
    public $timestamps = false;

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'task_priority_id');
    }
}
