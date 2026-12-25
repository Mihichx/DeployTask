<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int|null $initial_estimation
 * @property int $time_in_progress
 * @property int $time_in_review
 * @property int $wakapi_logged_time
 * @property int $total_actual_time
 * @property bool $is_overdue
 * @property int $task_id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Task $task
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric whereInitialEstimation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric whereIsOverdue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric whereTaskId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric whereTimeInProgress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric whereTimeInReview($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric whereTotalActualTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskTimeMetric whereWakapiLoggedTime($value)
 * @mixin \Eloquent
 */
#[Fillable([
    'initial_estimation',
    'time_in_progress',
    'time_in_review',
    'wakapi_logged_time',
    'total_actual_time',
    'is_overdue',
    'task_id',
    'user_id'
])]
class TaskTimeMetric extends Model
{
    protected function casts(): array
    {
        return [
            'is_overdue' => 'boolean',
        ];
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
