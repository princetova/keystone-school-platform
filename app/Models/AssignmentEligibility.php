<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $assignment_id
 * @property int $student_record_id
 * @property int $student_enrollment_id
 * @property-read Assignment $assignment
 * @property-read StudentRecord $studentRecord
 * @property-read StudentEnrollment $studentEnrollment
 * @property-read AssignmentSubmission|null $submission
 */
class AssignmentEligibility extends Model
{
    public $timestamps = false;

    protected $fillable = ['assignment_id', 'student_record_id', 'student_enrollment_id', 'created_at'];

    /** @return BelongsTo<Assignment, $this> */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /** @return BelongsTo<StudentRecord, $this> */
    public function studentRecord(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class);
    }

    /** @return BelongsTo<StudentEnrollment, $this> */
    public function studentEnrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    /** @return HasOne<AssignmentSubmission, $this> */
    public function submission(): HasOne
    {
        return $this->hasOne(AssignmentSubmission::class, 'assignment_eligibility_id');
    }

    protected function casts(): array
    {
        return ['created_at' => 'immutable_datetime'];
    }
}
