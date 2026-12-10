<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $teaching_assignment_id
 * @property int $academic_offering_id
 * @property int $teacher_record_id
 * @property string $term
 * @property string $title
 * @property string $instructions
 * @property string $maximum_marks
 * @property CarbonInterface $due_at
 * @property string $state
 * @property CarbonInterface|null $published_at
 * @property int|null $eligibilities_count
 * @property int|null $submissions_count
 * @property-read TeachingAssignment $teachingAssignment
 * @property-read AcademicOffering $academicOffering
 * @property-read TeacherRecord $teacherRecord
 * @property-read Collection<int, AssignmentMaterial> $materials
 * @property-read Collection<int, AssignmentEligibility> $eligibilities
 * @property-read Collection<int, AssignmentSubmission> $submissions
 */
class Assignment extends Model
{
    public const STATE_DRAFT = 'draft';

    public const STATE_PUBLISHED = 'published';

    protected $fillable = [
        'teaching_assignment_id', 'academic_offering_id', 'teacher_record_id',
        'term', 'title', 'instructions', 'maximum_marks', 'due_at', 'state',
        'published_at', 'created_by_user_id', 'updated_by_user_id',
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

    /** @return HasMany<AssignmentMaterial, $this> */
    public function materials(): HasMany
    {
        return $this->hasMany(AssignmentMaterial::class);
    }

    /** @return HasMany<AssignmentEligibility, $this> */
    public function eligibilities(): HasMany
    {
        return $this->hasMany(AssignmentEligibility::class);
    }

    /** @return HasMany<AssignmentSubmission, $this> */
    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    /** @return HasMany<AssignmentEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(AssignmentEvent::class);
    }

    protected function casts(): array
    {
        return [
            'maximum_marks' => 'decimal:2',
            'due_at' => 'immutable_datetime',
            'published_at' => 'immutable_datetime',
        ];
    }
}
