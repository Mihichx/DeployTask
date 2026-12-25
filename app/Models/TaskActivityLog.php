<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $action
 * @property string|null $old_value
 * @property string|null $new_value
 * @property int $user_id
 * @property int $task_id
 * @property string|null $previous_hash
 * @property string $hash
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Task $task
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog whereHash($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog whereNewValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog whereOldValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog wherePreviousHash($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog whereTaskId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskActivityLog whereUserId($value)
 * @mixin \Eloquent
 */
#[Fillable([
    'action',
    'old_value',
    'new_value',
    'user_id',
    'task_id',
    'previous_hash',
    'hash'
])]
class TaskActivityLog extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'task_id');
    }
}
