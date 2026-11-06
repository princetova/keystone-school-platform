<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/**
 * @property string $action
 * @property string $from_state
 * @property string $to_state
 * @property int $draft_revision_number
 * @property string|null $reason
 * @property CarbonImmutable $created_at
 */
class ExaminationReviewEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['examination_draft_id', 'actor_user_id', 'action', 'from_state', 'to_state', 'draft_revision_number', 'reason', 'context', 'created_at'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Examination review events are immutable.'));
        static::deleting(fn () => throw new LogicException('Examination review events are immutable.'));
    }

    protected function casts(): array
    {
        return ['draft_revision_number' => 'integer', 'context' => 'array', 'created_at' => 'immutable_datetime'];
    }
}
