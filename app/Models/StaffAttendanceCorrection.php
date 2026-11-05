<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/**
 * @property int $id
 * @property int $staff_attendance_record_id
 * @property CarbonInterface|null $previous_effective_check_in_at
 * @property CarbonInterface $new_effective_check_in_at
 * @property string|null $previous_effective_late_status
 * @property string $new_effective_late_status
 * @property string $reason
 * @property CarbonInterface $created_at
 */
class StaffAttendanceCorrection extends Model
{
    public $timestamps = false;

    protected $fillable = ['staff_attendance_record_id', 'previous_effective_check_in_at', 'new_effective_check_in_at', 'previous_effective_late_status', 'new_effective_late_status', 'reason', 'corrected_by_user_id', 'created_at'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Attendance corrections are immutable.'));
        static::deleting(fn () => throw new LogicException('Attendance corrections are immutable.'));
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['previous_effective_check_in_at' => 'immutable_datetime', 'new_effective_check_in_at' => 'immutable_datetime', 'created_at' => 'immutable_datetime'];
    }
}
