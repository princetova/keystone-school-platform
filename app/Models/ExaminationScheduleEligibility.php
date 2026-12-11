<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $student_record_id
 * @property int|null $student_enrollment_id
 * @property string $status
 */
class ExaminationScheduleEligibility extends Model
{
    public $timestamps = false;

    protected $fillable = ['examination_schedule_id', 'student_record_id', 'student_enrollment_id', 'status', 'reason', 'evaluated_at'];

    /** @return BelongsTo<StudentEnrollment, $this> */
    public function studentEnrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    /** @return BelongsTo<StudentRecord, $this> */
    public function studentRecord(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class);
    }

    protected function casts(): array
    {
        return ['evaluated_at' => 'immutable_datetime'];
    }
}
