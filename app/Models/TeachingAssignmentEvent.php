<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeachingAssignmentEvent extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'teacher_record_id',
        'teaching_assignment_id',
        'from_academic_offering_id',
        'to_academic_offering_id',
        'event_type',
        'reason',
        'performed_by_user_id',
        'context',
        'created_at',
    ];

    protected static function booted(): void
    {
        static::updating(fn () => throw new \LogicException('Teaching assignment events are immutable.'));
        static::deleting(fn () => throw new \LogicException('Teaching assignment events are immutable.'));
    }

    /** @return BelongsTo<TeacherRecord, $this> */
    public function teacherRecord(): BelongsTo
    {
        return $this->belongsTo(TeacherRecord::class);
    }

    /** @return BelongsTo<TeachingAssignment, $this> */
    public function teachingAssignment(): BelongsTo
    {
        return $this->belongsTo(TeachingAssignment::class);
    }

    /** @return BelongsTo<User, $this> */
    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by_user_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'context' => 'array',
            'created_at' => 'immutable_datetime',
        ];
    }
}
