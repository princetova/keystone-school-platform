<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $teacher_record_id
 * @property int $academic_offering_id
 * @property string $status
 * @property int|null $current_marker
 * @property CarbonInterface $assigned_at
 * @property CarbonInterface|null $revoked_at
 * @property string|null $reason
 * @property int|null $superseded_by_assignment_id
 * @property-read TeacherRecord $teacherRecord
 * @property-read AcademicOffering $academicOffering
 */
class TeachingAssignment extends Model
{
    public const STATUS_ASSIGNED = 'assigned';

    public const STATUS_CORRECTED = 'corrected';

    public const STATUS_REVOKED = 'revoked';

    protected $fillable = [
        'teacher_record_id',
        'academic_offering_id',
        'status',
        'current_marker',
        'assigned_at',
        'revoked_at',
        'reason',
        'created_by_user_id',
        'superseded_by_assignment_id',
    ];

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

    /** @return BelongsTo<TeachingAssignment, $this> */
    public function supersededBy(): BelongsTo
    {
        return $this->belongsTo(self::class, 'superseded_by_assignment_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'current_marker' => 'integer',
            'assigned_at' => 'immutable_datetime',
            'revoked_at' => 'immutable_datetime',
        ];
    }
}
