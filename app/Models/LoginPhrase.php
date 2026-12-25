<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $text
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoginPhrase newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoginPhrase newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoginPhrase query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoginPhrase whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoginPhrase whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoginPhrase whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoginPhrase whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LoginPhrase whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class LoginPhrase extends Model
{
    protected $fillable = [
        'text',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
