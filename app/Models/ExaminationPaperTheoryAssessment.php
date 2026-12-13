<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/** @property string $status @property string|null $awarded_marks @property string $theory_maximum */
class ExaminationPaperTheoryAssessment extends Model
{
    public const STATUS_AWAITING_SCRIPT = 'awaiting_paper_script';

    public const STATUS_RECEIVED = 'paper_script_received';

    public const STATUS_IN_PROGRESS = 'marking_in_progress';

    public const STATUS_MARKED = 'marked';

    public const STATUS_FINALIZED = 'finalized';

    public const STATUS_MISSING = 'missing_or_exception';

    protected $fillable = [
        'examination_attempt_id', 'theory_maximum', 'awarded_marks', 'status', 'teacher_comments',
        'received_by_user_id', 'received_at', 'teacher_user_id', 'draft_saved_at',
        'finalized_by_user_id', 'finalized_at', 'exception_reason',
    ];

    protected static function booted(): void
    {
        static::updating(function (self $assessment): void {
            if ($assessment->getOriginal('status') === self::STATUS_FINALIZED
                && $assessment->isDirty(['theory_maximum', 'awarded_marks', 'status', 'teacher_comments'])) {
                throw new LogicException('Finalized paper-theory assessments require an authorized correction workflow.');
            }
        });
    }

    /** @return BelongsTo<ExaminationAttempt, $this> */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExaminationAttempt::class, 'examination_attempt_id');
    }

    /** @return BelongsTo<User, $this> */
    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by_user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function finalizedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finalized_by_user_id');
    }

    protected function casts(): array
    {
        return [
            'theory_maximum' => 'decimal:2',
            'awarded_marks' => 'decimal:2',
            'received_at' => 'immutable_datetime',
            'draft_saved_at' => 'immutable_datetime',
            'finalized_at' => 'immutable_datetime',
        ];
    }
}
