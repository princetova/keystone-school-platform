<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $teacher_record_id
 * @property CarbonInterface $date_from
 * @property CarbonInterface $date_to
 * @property string $type
 * @property string $reason
 * @property CarbonInterface|null $revoked_at
 * @property-read TeacherRecord $teacherRecord
 */
class StaffAttendanceException extends Model
{
    protected $fillable = ['teacher_record_id', 'date_from', 'date_to', 'type', 'reason', 'approved_by_user_id', 'revoked_at'];

    /** @return BelongsTo<TeacherRecord, $this> */
    public function teacherRecord(): BelongsTo
    {
        return $this->belongsTo(TeacherRecord::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['date_from' => 'immutable_date', 'date_to' => 'immutable_date', 'revoked_at' => 'immutable_datetime'];
    }
}
