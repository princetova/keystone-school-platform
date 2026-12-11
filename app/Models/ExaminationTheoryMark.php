<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/** @property string $status @property string|null $awarded_marks @property string $maximum_marks */
class ExaminationTheoryMark extends Model
{
    public const STATUS_UNMARKED = 'unmarked';

    public const STATUS_IN_PROGRESS = 'marking_in_progress';

    public const STATUS_DRAFT = 'draft_saved';

    public const STATUS_FINALIZED = 'teacher_finalized';

    public const STATUS_AWAITING_ADMIN = 'awaiting_admin_review';

    protected $fillable = [
        'examination_attempt_id', 'examination_attempt_answer_id', 'teacher_user_id',
        'finalized_by_user_id', 'question_index', 'maximum_marks', 'awarded_marks',
        'status', 'comments', 'annotations', 'draft_saved_at', 'finalized_at',
    ];

    protected static function booted(): void
    {
        static::updating(function (self $mark): void {
            if ($mark->getOriginal('status') === self::STATUS_FINALIZED || $mark->getOriginal('status') === self::STATUS_AWAITING_ADMIN) {
                throw new LogicException('Finalized theory marks require an explicit authorized correction workflow.');
            }
        });
    }

    /** @return BelongsTo<ExaminationAttempt, $this> */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExaminationAttempt::class, 'examination_attempt_id');
    }

    /** @return BelongsTo<ExaminationAttemptAnswer, $this> */
    public function answer(): BelongsTo
    {
        return $this->belongsTo(ExaminationAttemptAnswer::class, 'examination_attempt_answer_id');
    }

    protected function casts(): array
    {
        return [
            'question_index' => 'integer',
            'maximum_marks' => 'decimal:2',
            'awarded_marks' => 'decimal:2',
            'annotations' => 'array',
            'draft_saved_at' => 'immutable_datetime',
            'finalized_at' => 'immutable_datetime',
        ];
    }
}
