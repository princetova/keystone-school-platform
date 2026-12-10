<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * @property string $action
 * @property CarbonImmutable $created_at
 */
class PracticeAttemptEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['practice_attempt_id', 'actor_user_id', 'action', 'context', 'created_at'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Practice attempt events are immutable.'));
        static::deleting(fn () => throw new LogicException('Practice attempt events are immutable.'));
    }

    /** @return BelongsTo<PracticeAttempt, $this> */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(PracticeAttempt::class, 'practice_attempt_id');
    }

    /** @return BelongsTo<User, $this> */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    protected function casts(): array
    {
        return ['context' => 'array', 'created_at' => 'immutable_datetime'];
    }
}
