<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $attendance_workday_id
 * @property int $teacher_record_id
 * @property int $attendance_reporting_point_id
 * @property int $attendance_verifier_id
 * @property CarbonInterface $attendance_date
 * @property CarbonInterface $checked_in_at
 * @property CarbonInterface|null $effective_check_in_at
 * @property string $status
 * @property string $late_status
 * @property string|null $effective_late_status
 * @property string $verification_method
 * @property string $evidence_hash
 * @property-read TeacherRecord $teacherRecord
 * @property-read AttendanceReportingPoint $reportingPoint
 * @property-read AttendanceVerifier $verifier
 */
class StaffAttendanceRecord extends Model
{
    protected $fillable = ['attendance_workday_id', 'teacher_record_id', 'attendance_reporting_point_id', 'attendance_verifier_id', 'attendance_date', 'checked_in_at', 'effective_check_in_at', 'status', 'late_status', 'effective_late_status', 'verification_method', 'evidence_hash'];

    /** @return BelongsTo<TeacherRecord, $this> */
    public function teacherRecord(): BelongsTo
    {
        return $this->belongsTo(TeacherRecord::class);
    }

    /** @return BelongsTo<AttendanceReportingPoint, $this> */
    public function reportingPoint(): BelongsTo
    {
        return $this->belongsTo(AttendanceReportingPoint::class, 'attendance_reporting_point_id');
    }

    /** @return BelongsTo<AttendanceVerifier, $this> */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(AttendanceVerifier::class, 'attendance_verifier_id');
    }

    /** @return HasMany<StaffAttendanceCorrection, $this> */
    public function corrections(): HasMany
    {
        return $this->hasMany(StaffAttendanceCorrection::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['attendance_date' => 'immutable_date', 'checked_in_at' => 'immutable_datetime', 'effective_check_in_at' => 'immutable_datetime'];
    }
}
