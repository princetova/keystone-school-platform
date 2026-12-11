<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimetableEntry extends Model
{
    protected $fillable = ['timetable_id', 'timetable_block_id', 'academic_offering_id', 'teaching_assignment_id', 'title'];

    /** @return BelongsTo<Timetable, $this> */
    public function timetable(): BelongsTo
    {
        return $this->belongsTo(Timetable::class);
    }

    /** @return BelongsTo<TimetableBlock, $this> */
    public function block(): BelongsTo
    {
        return $this->belongsTo(TimetableBlock::class, 'timetable_block_id');
    }

    /** @return BelongsTo<AcademicOffering, $this> */
    public function offering(): BelongsTo
    {
        return $this->belongsTo(AcademicOffering::class, 'academic_offering_id');
    }

    /** @return BelongsTo<TeachingAssignment, $this> */
    public function teachingAssignment(): BelongsTo
    {
        return $this->belongsTo(TeachingAssignment::class);
    }
}
