<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $examination_schedule_id
 * @property int $examination_approved_version_id
 * @property int $student_record_id
 * @property string $status
 * @property CarbonImmutable $started_at
 * @property CarbonImmutable $deadline_at
 * @property CarbonImmutable $last_activity_at
 * @property CarbonImmutable|null $submitted_at
 * @property string|null $submission_reason
 * @property string|null $receipt_code
 * @property-read ExaminationSchedule $schedule
 * @property-read ExaminationApprovedVersion $approvedVersion
 * @property-read StudentRecord $studentRecord
 * @property-read ExaminationMarkingRun|null $markingRun
 * @property-read Collection<int, ExaminationTheoryMark> $theoryMarks
 * @property-read ExaminationPaperTheoryAssessment|null $paperTheoryAssessment
 * @property-read Collection<int, ExaminationResultVersion> $resultVersions
 */
class ExaminationAttempt extends Model
{
    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_SUBMITTED = 'submitted';

    protected $fillable = ['examination_schedule_id', 'examination_approved_version_id', 'student_record_id', 'status', 'started_at', 'deadline_at', 'last_activity_at', 'submitted_at', 'submission_reason', 'receipt_code'];

    /** @return BelongsTo<ExaminationSchedule, $this> */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(ExaminationSchedule::class, 'examination_schedule_id');
    }

    /** @return BelongsTo<ExaminationApprovedVersion, $this> */
    public function approvedVersion(): BelongsTo
    {
        return $this->belongsTo(ExaminationApprovedVersion::class, 'examination_approved_version_id');
    }

    /** @return BelongsTo<StudentRecord, $this> */
    public function studentRecord(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class);
    }

    /** @return HasMany<ExaminationAttemptAnswer, $this> */
    public function answers(): HasMany
    {
        return $this->hasMany(ExaminationAttemptAnswer::class);
    }

    /** @return HasMany<ExaminationAttemptEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(ExaminationAttemptEvent::class);
    }

    /** @return HasMany<ExaminationQuestionFlag, $this> */
    public function flags(): HasMany
    {
        return $this->hasMany(ExaminationQuestionFlag::class);
    }

    /** @return HasMany<ExaminationQuestionProblemReport, $this> */
    public function problemReports(): HasMany
    {
        return $this->hasMany(ExaminationQuestionProblemReport::class);
    }

    /** @return HasOne<ExaminationMarkingRun, $this> */
    public function markingRun(): HasOne
    {
        return $this->hasOne(ExaminationMarkingRun::class);
    }

    /** @return HasMany<ExaminationTheoryMark, $this> */
    public function theoryMarks(): HasMany
    {
        return $this->hasMany(ExaminationTheoryMark::class)->orderBy('question_index');
    }

    /** @return HasOne<ExaminationPaperTheoryAssessment, $this> */
    public function paperTheoryAssessment(): HasOne
    {
        return $this->hasOne(ExaminationPaperTheoryAssessment::class);
    }

    /** @return HasMany<ExaminationResultVersion, $this> */
    public function resultVersions(): HasMany
    {
        return $this->hasMany(ExaminationResultVersion::class)->orderByDesc('version_number');
    }

    protected function casts(): array
    {
        return ['started_at' => 'immutable_datetime', 'deadline_at' => 'immutable_datetime', 'last_activity_at' => 'immutable_datetime', 'submitted_at' => 'immutable_datetime'];
    }
}
