<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * @property string $action
 * @property string|null $from_status
 * @property string|null $to_status
 * @property int|null $version_number
 * @property CarbonImmutable $created_at
 */
class PracticeQuestionEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['practice_question_id', 'actor_user_id', 'action', 'from_status', 'to_status', 'version_number', 'reason', 'context', 'created_at'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Practice question events are immutable.'));
        static::deleting(fn () => throw new LogicException('Practice question events are immutable.'));
    }

    protected function casts(): array
    {
        return ['version_number' => 'integer', 'context' => 'array', 'created_at' => 'immutable_datetime'];
    }

    /** @return BelongsTo<PracticeQuestion, $this> */
    public function question(): BelongsTo
    {
        return $this->belongsTo(PracticeQuestion::class, 'practice_question_id');
    }

    /** @return BelongsTo<User, $this> */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}
