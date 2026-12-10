<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'assignment_id', 'assignment_submission_id', 'student_record_id',
        'actor_user_id', 'event_type', 'context', 'created_at',
    ];

    protected static function booted(): void
    {
        static::updating(fn () => throw new \LogicException('Assignment events are immutable.'));
        static::deleting(fn () => throw new \LogicException('Assignment events are immutable.'));
    }

    protected function casts(): array
    {
        return ['context' => 'array', 'created_at' => 'immutable_datetime'];
    }
}
