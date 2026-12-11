<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $academic_session_id
 * @property int $school_term_id
 * @property int $school_grade_id
 * @property int $version_number
 * @property string $state
 * @property string|null $review_feedback
 * @property CarbonInterface|null $published_at
 * @property CarbonInterface|null $archived_at
 * @property int|null $reviewed_by_user_id
 * @property int|null $published_by_user_id
 */
class Timetable extends Model
{
    public const DRAFT = 'draft';

    public const READY_FOR_REVIEW = 'ready_for_review';

    public const APPROVED = 'approved';

    public const PUBLISHED = 'published';

    public const RETURNED = 'returned';

    public const ARCHIVED = 'archived';

    protected $fillable = ['academic_session_id', 'school_term_id', 'school_grade_id', 'version_number', 'state', 'review_feedback', 'created_by_user_id', 'updated_by_user_id', 'submitted_by_user_id', 'reviewed_by_user_id', 'published_by_user_id', 'submitted_at', 'reviewed_at', 'published_at', 'archived_at'];

    /** @return BelongsTo<AcademicSession, $this> */
    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    /** @return BelongsTo<SchoolTerm, $this> */
    public function schoolTerm(): BelongsTo
    {
        return $this->belongsTo(SchoolTerm::class);
    }

    /** @return BelongsTo<SchoolGrade, $this> */
    public function schoolGrade(): BelongsTo
    {
        return $this->belongsTo(SchoolGrade::class);
    }

    /** @return HasMany<TimetableEntry, $this> */
    public function entries(): HasMany
    {
        return $this->hasMany(TimetableEntry::class);
    }

    /** @return HasMany<TimetableEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(TimetableEvent::class);
    }

    protected function casts(): array
    {
        return ['version_number' => 'integer', 'submitted_at' => 'immutable_datetime', 'reviewed_at' => 'immutable_datetime', 'published_at' => 'immutable_datetime', 'archived_at' => 'immutable_datetime'];
    }
}
