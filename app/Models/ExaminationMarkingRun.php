<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $examination_attempt_id
 * @property int $examination_approved_version_id
 * @property string $status
 * @property string|null $objective_total
 * @property int $objective_question_count
 * @property int $marked_question_count
 * @property string $version_content_hash
 * @property int $retry_count
 * @property string|null $error_code
 * @property string|null $error_message
 * @property CarbonImmutable|null $started_at
 * @property CarbonImmutable|null $completed_at
 * @property-read ExaminationAttempt $attempt
 * @property-read ExaminationApprovedVersion $approvedVersion
 */
class ExaminationMarkingRun extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'examination_attempt_id',
        'examination_approved_version_id',
        'status',
        'objective_total',
        'objective_question_count',
        'marked_question_count',
        'version_content_hash',
        'retry_count',
        'error_code',
        'error_message',
        'started_at',
        'completed_at',
    ];

    /** @return BelongsTo<ExaminationAttempt, $this> */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExaminationAttempt::class, 'examination_attempt_id');
    }

    /** @return BelongsTo<ExaminationApprovedVersion, $this> */
    public function approvedVersion(): BelongsTo
    {
        return $this->belongsTo(ExaminationApprovedVersion::class, 'examination_approved_version_id');
    }

    /** @return HasMany<ExaminationObjectiveMark, $this> */
    public function objectiveMarks(): HasMany
    {
        return $this->hasMany(ExaminationObjectiveMark::class);
    }

    protected function casts(): array
    {
        return [
            'objective_total' => 'decimal:2',
            'objective_question_count' => 'integer',
            'marked_question_count' => 'integer',
            'retry_count' => 'integer',
            'started_at' => 'immutable_datetime',
            'completed_at' => 'immutable_datetime',
        ];
    }
}
