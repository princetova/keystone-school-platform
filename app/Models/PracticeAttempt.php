<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $student_record_id
 * @property int $school_grade_id
 * @property int $subject_id
 * @property string|null $topic
 * @property string|null $collection_name
 * @property string $status
 * @property int $question_count
 * @property int $answered_count
 * @property int $correct_count
 * @property string|null $score_percent
 * @property CarbonInterface $started_at
 * @property CarbonInterface|null $submitted_at
 */
class PracticeAttempt extends Model
{
    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_SUBMITTED = 'submitted';

    protected $fillable = ['student_record_id', 'school_grade_id', 'subject_id', 'topic', 'collection_name', 'status', 'question_count', 'answered_count', 'correct_count', 'score_percent', 'started_at', 'submitted_at'];

    /** @return BelongsTo<StudentRecord, $this> */
    public function studentRecord(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class);
    }

    /** @return BelongsTo<SchoolGrade, $this> */
    public function schoolGrade(): BelongsTo
    {
        return $this->belongsTo(SchoolGrade::class);
    }

    /** @return BelongsTo<Subject, $this> */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /** @return HasMany<PracticeAttemptQuestion, $this> */
    public function questions(): HasMany
    {
        return $this->hasMany(PracticeAttemptQuestion::class)->orderBy('sequence');
    }

    /** @return HasMany<PracticeAttemptEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(PracticeAttemptEvent::class)->latest('created_at');
    }

    protected function casts(): array
    {
        return [
            'question_count' => 'integer', 'answered_count' => 'integer', 'correct_count' => 'integer',
            'score_percent' => 'decimal:2', 'started_at' => 'immutable_datetime', 'submitted_at' => 'immutable_datetime',
        ];
    }
}
