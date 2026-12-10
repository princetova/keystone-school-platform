<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $assignment_id
 * @property int $assignment_eligibility_id
 * @property int $student_record_id
 * @property int $academic_session_id
 * @property string|null $typed_response
 * @property string $status
 * @property CarbonInterface|null $submitted_at
 * @property string|null $feedback
 * @property string|null $awarded_marks
 * @property int|null $reviewed_by_user_id
 * @property CarbonInterface|null $review_saved_at
 * @property CarbonInterface|null $feedback_released_at
 * @property-read Assignment $assignment
 * @property-read AssignmentEligibility $eligibility
 * @property-read StudentRecord $studentRecord
 * @property-read Collection<int, AssignmentSubmissionAttachment> $attachments
 */
class AssignmentSubmission extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_UNDER_REVIEW = 'under_review';

    public const STATUS_REVIEWED = 'reviewed';

    protected $fillable = [
        'assignment_id', 'assignment_eligibility_id', 'student_record_id',
        'academic_session_id', 'typed_response', 'status', 'submitted_at',
        'feedback', 'awarded_marks', 'reviewed_by_user_id', 'review_saved_at',
        'feedback_released_at',
    ];

    /** @return BelongsTo<Assignment, $this> */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /** @return BelongsTo<AssignmentEligibility, $this> */
    public function eligibility(): BelongsTo
    {
        return $this->belongsTo(AssignmentEligibility::class, 'assignment_eligibility_id');
    }

    /** @return BelongsTo<StudentRecord, $this> */
    public function studentRecord(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class);
    }

    /** @return HasMany<AssignmentSubmissionAttachment, $this> */
    public function attachments(): HasMany
    {
        return $this->hasMany(AssignmentSubmissionAttachment::class);
    }

    protected function casts(): array
    {
        return [
            'awarded_marks' => 'decimal:2',
            'submitted_at' => 'immutable_datetime',
            'review_saved_at' => 'immutable_datetime',
            'feedback_released_at' => 'immutable_datetime',
        ];
    }
}
