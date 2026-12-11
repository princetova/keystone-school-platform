<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

/**
 * @property array<string, mixed> $snapshot
 * @property CarbonImmutable|null $approved_at
 * @property CarbonImmutable|null $published_at
 */

/**
 * An immutable, server-calculated result snapshot. Workflow metadata may move
 * through moderation, but marks and the snapshot itself are never overwritten.
 */
class ExaminationResultVersion extends Model
{
    public const STATUS_MARKING_IN_PROGRESS = 'marking_in_progress';

    public const STATUS_MARKING_COMPLETE = 'marking_complete';

    public const STATUS_AWAITING_ADMIN_REVIEW = 'awaiting_admin_review';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_RETURNED = 'returned';

    public const STATUS_WITHHELD = 'withheld';

    public const STATUS_EXCEPTION = 'exception';

    protected $fillable = [
        'examination_attempt_id', 'student_record_id', 'examination_schedule_id',
        'examination_approved_version_id', 'version_number', 'status',
        'objective_obtained', 'objective_maximum', 'theory_obtained', 'theory_maximum',
        'total_obtained', 'total_maximum', 'percentage', 'snapshot', 'snapshot_hash',
        'created_by_user_id', 'approved_by_user_id', 'published_by_user_id',
        'approved_at', 'published_at', 'decision_reason',
    ];

    protected static function booted(): void
    {
        static::updating(function (self $result): void {
            foreach ([
                'examination_attempt_id', 'student_record_id', 'examination_schedule_id',
                'examination_approved_version_id', 'version_number', 'objective_obtained',
                'objective_maximum', 'theory_obtained', 'theory_maximum', 'total_obtained',
                'total_maximum', 'percentage', 'snapshot', 'snapshot_hash',
            ] as $attribute) {
                if ($result->isDirty($attribute)) {
                    throw new LogicException('Result snapshots are immutable; create a new result version for a correction.');
                }
            }
        });
        static::deleting(fn (): never => throw new LogicException('Result versions are immutable and cannot be deleted.'));
    }

    /** @return BelongsTo<ExaminationAttempt, $this> */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExaminationAttempt::class, 'examination_attempt_id');
    }

    /** @return BelongsTo<StudentRecord, $this> */
    public function studentRecord(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class);
    }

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

    /** @return HasMany<ExaminationResultEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(ExaminationResultEvent::class)->orderBy('created_at');
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function publishedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by_user_id');
    }

    protected function casts(): array
    {
        return [
            'snapshot' => 'array',
            'version_number' => 'integer',
            'objective_obtained' => 'decimal:2',
            'objective_maximum' => 'decimal:2',
            'theory_obtained' => 'decimal:2',
            'theory_maximum' => 'decimal:2',
            'total_obtained' => 'decimal:2',
            'total_maximum' => 'decimal:2',
            'percentage' => 'decimal:2',
            'approved_at' => 'immutable_datetime',
            'published_at' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    /** @return array<string, mixed> */
    public function snapshotData(): array
    {
        $snapshot = $this->getAttribute('snapshot');

        return is_array($snapshot) ? $snapshot : [];
    }

    public function publishedDate(): ?CarbonImmutable
    {
        $published = $this->getAttribute('published_at');

        return $published instanceof CarbonImmutable ? $published : ($published === null ? null : CarbonImmutable::parse((string) $published));
    }
}
