<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $academic_offering_id
 * @property int $examination_approved_version_id
 * @property CarbonImmutable $opens_at
 * @property CarbonImmutable $closes_at
 * @property int $duration_minutes
 * @property string $state
 * @property-read ExaminationApprovedVersion $approvedVersion
 * @property-read AcademicOffering $academicOffering
 */
class ExaminationSchedule extends Model
{
    public const STATE_SCHEDULED = 'scheduled';

    public const STATE_AVAILABLE = 'available';

    public const STATE_CLOSED = 'closed';

    protected $fillable = ['examination_approved_version_id', 'academic_offering_id', 'opens_at', 'closes_at', 'duration_minutes', 'instructions', 'state', 'created_by_user_id'];

    /** @return BelongsTo<ExaminationApprovedVersion, $this> */
    public function approvedVersion(): BelongsTo
    {
        return $this->belongsTo(ExaminationApprovedVersion::class, 'examination_approved_version_id');
    }

    /** @return BelongsTo<AcademicOffering, $this> */
    public function academicOffering(): BelongsTo
    {
        return $this->belongsTo(AcademicOffering::class);
    }

    /** @return HasMany<ExaminationScheduleEligibility, $this> */
    public function eligibilities(): HasMany
    {
        return $this->hasMany(ExaminationScheduleEligibility::class);
    }

    /** @return HasMany<ExaminationAttempt, $this> */
    public function attempts(): HasMany
    {
        return $this->hasMany(ExaminationAttempt::class);
    }

    protected function casts(): array
    {
        return ['opens_at' => 'immutable_datetime', 'closes_at' => 'immutable_datetime', 'duration_minutes' => 'integer'];
    }
}
