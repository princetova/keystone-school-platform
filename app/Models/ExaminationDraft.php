<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $teacher_record_id
 * @property int $academic_offering_id
 * @property string $examination_type
 * @property string $title
 * @property int $duration_minutes
 * @property int $expected_objective_count
 * @property int $expected_theory_count
 * @property string $expected_total_marks
 * @property string $state
 * @property int $revision_number
 * @property CarbonInterface|null $import_reviewed_at
 * @property CarbonInterface|null $ready_for_review_at
 * @property CarbonInterface|null $submitted_at
 * @property CarbonInterface|null $updated_at
 * @property-read TeacherRecord $teacherRecord
 * @property-read AcademicOffering $academicOffering
 */
class ExaminationDraft extends Model
{
    public const RESPONSE_MODE_DIGITAL = 'digital';

    public const RESPONSE_MODE_HYBRID = 'hybrid';

    public const STATE_DRAFT = 'draft';

    public const STATE_READY = 'ready_for_review';

    public const STATE_SUBMITTED = 'submitted_for_approval';

    public const STATE_RETURNED = 'returned_for_corrections';

    public const STATE_REJECTED = 'rejected';

    public const STATE_APPROVED = 'approved';

    public const STATE_SCHEDULED = 'scheduled';

    public const STATE_AVAILABLE = 'available';

    public const STATE_CLOSED = 'closed';

    protected $fillable = ['teacher_record_id', 'academic_offering_id', 'examination_type', 'response_mode', 'title', 'duration_minutes', 'expected_objective_count', 'expected_theory_count', 'expected_total_marks', 'state', 'revision_number', 'import_reviewed_at', 'ready_for_review_at', 'submitted_at'];

    /** @return BelongsTo<TeacherRecord, $this> */
    public function teacherRecord(): BelongsTo
    {
        return $this->belongsTo(TeacherRecord::class);
    }

    /** @return BelongsTo<AcademicOffering, $this> */
    public function academicOffering(): BelongsTo
    {
        return $this->belongsTo(AcademicOffering::class);
    }

    /** @return HasMany<ExaminationQuestion, $this> */
    public function questions(): HasMany
    {
        return $this->hasMany(ExaminationQuestion::class)->orderBy('sequence');
    }

    /** @return HasMany<ExaminationDraftRevision, $this> */
    public function revisions(): HasMany
    {
        return $this->hasMany(ExaminationDraftRevision::class)->orderByDesc('revision_number');
    }

    /** @return HasMany<ExaminationImportJob, $this> */
    public function importJobs(): HasMany
    {
        return $this->hasMany(ExaminationImportJob::class)->latest();
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['duration_minutes' => 'integer', 'expected_objective_count' => 'integer', 'expected_theory_count' => 'integer', 'expected_total_marks' => 'decimal:2', 'revision_number' => 'integer', 'import_reviewed_at' => 'immutable_datetime', 'ready_for_review_at' => 'immutable_datetime', 'submitted_at' => 'immutable_datetime'];
    }
}
