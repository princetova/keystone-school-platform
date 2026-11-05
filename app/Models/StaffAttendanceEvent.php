<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/**
 * @property int $id
 * @property int|null $staff_attendance_record_id
 * @property int $teacher_record_id
 * @property int|null $attendance_workday_id
 * @property int|null $actor_user_id
 * @property string $event_type
 * @property array<string, mixed>|null $context
 * @property CarbonInterface $created_at
 */
class StaffAttendanceEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['staff_attendance_record_id', 'teacher_record_id', 'attendance_workday_id', 'actor_user_id', 'event_type', 'context', 'created_at'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Attendance events are immutable.'));
        static::deleting(fn () => throw new LogicException('Attendance events are immutable.'));
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['context' => 'array', 'created_at' => 'immutable_datetime'];
    }
}
