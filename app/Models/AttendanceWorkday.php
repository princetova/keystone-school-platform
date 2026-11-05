<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $attendance_reporting_point_id
 * @property CarbonInterface $work_date
 * @property string $opens_at
 * @property string|null $late_after
 * @property string $attendance_cutoff
 * @property string $closes_at
 * @property string $status
 * @property-read AttendanceReportingPoint $reportingPoint
 * @property-read Collection<int, TeacherRecord> $teachers
 */
class AttendanceWorkday extends Model
{
    protected $fillable = ['attendance_reporting_point_id', 'work_date', 'opens_at', 'late_after', 'attendance_cutoff', 'closes_at', 'status', 'created_by_user_id', 'updated_by_user_id'];

    /** @return BelongsTo<AttendanceReportingPoint, $this> */
    public function reportingPoint(): BelongsTo
    {
        return $this->belongsTo(AttendanceReportingPoint::class, 'attendance_reporting_point_id');
    }

    /** @return BelongsToMany<TeacherRecord, $this> */
    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(TeacherRecord::class, 'attendance_workday_teachers')->withTimestamps();
    }

    /** @return HasMany<StaffAttendanceRecord, $this> */
    public function records(): HasMany
    {
        return $this->hasMany(StaffAttendanceRecord::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['work_date' => 'immutable_date'];
    }
}
