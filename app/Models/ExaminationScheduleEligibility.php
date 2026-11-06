<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $student_record_id
 * @property int|null $student_enrollment_id
 * @property string $status
 */
class ExaminationScheduleEligibility extends Model
{
    public $timestamps = false;

    protected $fillable = ['examination_schedule_id', 'student_record_id', 'student_enrollment_id', 'status', 'reason', 'evaluated_at'];

    protected function casts(): array
    {
        return ['evaluated_at' => 'immutable_datetime'];
    }
}
