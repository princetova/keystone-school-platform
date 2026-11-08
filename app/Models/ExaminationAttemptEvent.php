<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

class ExaminationAttemptEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['examination_attempt_id', 'event_type', 'question_index', 'context', 'created_at'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Examination attempt events are immutable.'));
        static::deleting(fn () => throw new LogicException('Examination attempt events are immutable.'));
    }

    protected function casts(): array
    {
        return ['question_index' => 'integer', 'context' => 'array', 'created_at' => 'immutable_datetime'];
    }
}
