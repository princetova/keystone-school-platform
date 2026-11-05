<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $student_record_id
 * @property int $academic_session_id
 * @property int $school_grade_id
 * @property string $status
 * @property int|null $current_marker
 * @property CarbonImmutable|null $effective_on
 * @property CarbonImmutable|null $ended_at
 * @property string|null $reason
 * @property int|null $superseded_by_enrollment_id
 * @property CarbonImmutable|null $created_at
 * @property-read StudentRecord $studentRecord
 * @property-read AcademicSession $academicSession
 * @property-read SchoolGrade $schoolGrade
 */
class StudentEnrollment extends Model
{
    public const STATUS_ENROLLED = 'enrolled';

    public const STATUS_SUPERSEDED = 'superseded';

    protected $fillable = [
        'student_record_id',
        'academic_session_id',
        'school_grade_id',
        'status',
        'current_marker',
        'effective_on',
        'ended_at',
        'reason',
        'created_by_user_id',
        'superseded_by_enrollment_id',
    ];

    /** @return BelongsTo<StudentRecord, $this> */
    public function studentRecord(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class);
    }

    /** @return BelongsTo<AcademicSession, $this> */
    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    /** @return BelongsTo<SchoolGrade, $this> */
    public function schoolGrade(): BelongsTo
    {
        return $this->belongsTo(SchoolGrade::class);
    }

    /** @return BelongsTo<StudentEnrollment, $this> */
    public function supersededBy(): BelongsTo
    {
        return $this->belongsTo(self::class, 'superseded_by_enrollment_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'current_marker' => 'integer',
            'effective_on' => 'immutable_date',
            'ended_at' => 'immutable_datetime',
        ];
    }
}
