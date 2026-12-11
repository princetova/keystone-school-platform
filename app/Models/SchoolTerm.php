<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $academic_session_id
 */
class SchoolTerm extends Model
{
    protected $fillable = ['academic_session_id', 'name', 'code', 'starts_on', 'ends_on', 'sequence', 'is_current', 'created_by_user_id'];

    /** @return BelongsTo<AcademicSession, $this> */
    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    /** @return HasMany<TimetableBlock, $this> */
    public function blocks(): HasMany
    {
        return $this->hasMany(TimetableBlock::class);
    }

    /** @return HasMany<Timetable, $this> */
    public function timetables(): HasMany
    {
        return $this->hasMany(Timetable::class);
    }

    protected function casts(): array
    {
        return ['starts_on' => 'immutable_date', 'ends_on' => 'immutable_date', 'sequence' => 'integer', 'is_current' => 'boolean'];
    }
}
