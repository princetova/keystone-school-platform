<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $assignment_submission_id
 * @property int $student_record_id
 * @property string $original_name
 * @property string $stored_path
 * @property string $mime_type
 * @property int $size_bytes
 * @property-read AssignmentSubmission $submission
 */
class AssignmentSubmissionAttachment extends Model
{
    protected $fillable = [
        'assignment_submission_id', 'student_record_id', 'original_name',
        'stored_path', 'mime_type', 'size_bytes',
    ];

    /** @return BelongsTo<AssignmentSubmission, $this> */
    public function submission(): BelongsTo
    {
        return $this->belongsTo(AssignmentSubmission::class, 'assignment_submission_id');
    }
}
