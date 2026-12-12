<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int|null $submitted_by_user_id
 * @property int|null $approved_by_user_id
 * @property int|null $activated_by_user_id
 * @property int $amount_minor
 * @property CarbonInterface $effective_from
 * @property CarbonInterface|null $effective_until
 */
class FeeStructure extends Model
{
    public const STATE_DRAFT = 'draft';

    public const STATE_SUBMITTED = 'submitted';

    public const STATE_APPROVED = 'approved';

    public const STATE_ACTIVE = 'active';

    public const STATE_RETURNED = 'returned';

    public const STATE_SUPERSEDED = 'superseded';

    public const STATE_ARCHIVED = 'archived';

    protected $fillable = ['academic_session_id', 'school_term_id', 'school_grade_id', 'category', 'description', 'amount_minor', 'currency', 'effective_from', 'effective_until', 'state', 'review_feedback', 'created_by_user_id', 'submitted_by_user_id', 'approved_by_user_id', 'activated_by_user_id', 'submitted_at', 'approved_at', 'activated_at', 'superseded_at', 'archived_at'];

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

    /** @return HasMany<FeeStructureEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(FeeStructureEvent::class);
    }

    protected function casts(): array
    {
        return ['amount_minor' => 'integer', 'effective_from' => 'immutable_date', 'effective_until' => 'immutable_date', 'submitted_at' => 'immutable_datetime', 'approved_at' => 'immutable_datetime', 'activated_at' => 'immutable_datetime', 'superseded_at' => 'immutable_datetime', 'archived_at' => 'immutable_datetime'];
    }
}
