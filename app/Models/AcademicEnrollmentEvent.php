<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicEnrollmentEvent extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'student_record_id',
        'academic_session_id',
        'student_enrollment_id',
        'from_school_grade_id',
        'to_school_grade_id',
        'event_type',
        'reason',
        'performed_by_user_id',
        'context',
        'created_at',
    ];

    protected static function booted(): void
    {
        static::updating(fn () => throw new \LogicException('Academic enrollment events are immutable.'));
        static::deleting(fn () => throw new \LogicException('Academic enrollment events are immutable.'));
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'context' => 'array',
            'created_at' => 'immutable_datetime',
        ];
    }
}
