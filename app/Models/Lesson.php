<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read TeachingAssignment $teachingAssignment
 * @property-read AcademicOffering $academicOffering
 * @property-read TeacherRecord $teacherRecord
 * @property CarbonInterface|null $published_at
 * @property CarbonInterface|null $updated_at
 * @property CarbonInterface|null $created_at
 */
class Lesson extends Model
{
    public const STATE_DRAFT = 'draft';

    public const STATE_SUBMITTED = 'submitted';

    public const STATE_UNDER_REVIEW = 'under_review';

    public const STATE_APPROVED = 'approved';

    public const STATE_PUBLISHED = 'published';

    public const STATE_RETURNED = 'returned';

    public const STATE_ARCHIVED = 'archived';

    protected $fillable = [
        'teaching_assignment_id', 'academic_offering_id', 'teacher_record_id', 'term',
        'title', 'topic', 'subtopic', 'lesson_sequence', 'estimated_duration_minutes',
        'state', 'submitted_at', 'approved_at', 'published_at', 'returned_at',
        'archived_at', 'created_by_user_id', 'updated_by_user_id',
    ];

    /** @return BelongsTo<TeachingAssignment, $this> */
    public function teachingAssignment(): BelongsTo
    {
        return $this->belongsTo(TeachingAssignment::class);
    }

    /** @return BelongsTo<AcademicOffering, $this> */
    public function academicOffering(): BelongsTo
    {
        return $this->belongsTo(AcademicOffering::class);
    }

    /** @return BelongsTo<TeacherRecord, $this> */
    public function teacherRecord(): BelongsTo
    {
        return $this->belongsTo(TeacherRecord::class);
    }

    /** @return HasMany<LessonVersion, $this> */
    public function versions(): HasMany
    {
        return $this->hasMany(LessonVersion::class);
    }

    /** @return HasMany<LessonResource, $this> */
    public function resources(): HasMany
    {
        return $this->hasMany(LessonResource::class);
    }

    /** @return HasMany<LessonEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(LessonEvent::class);
    }

    /** @return HasMany<StudentLessonProgress, $this> */
    public function progress(): HasMany
    {
        return $this->hasMany(StudentLessonProgress::class);
    }

    public function latestVersion(): ?LessonVersion
    {
        return $this->versions()->latest('version_number')->first();
    }

    public function isPublished(): bool
    {
        return $this->state === self::STATE_PUBLISHED;
    }

    protected function casts(): array
    {
        return [
            'submitted_at' => 'immutable_datetime', 'approved_at' => 'immutable_datetime',
            'published_at' => 'immutable_datetime', 'returned_at' => 'immutable_datetime',
            'archived_at' => 'immutable_datetime',
        ];
    }
}
