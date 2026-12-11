<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimetableBlock extends Model
{
    public const TEACHING = 'teaching';

    public const BREAK = 'break';

    public const ASSEMBLY = 'assembly';

    public const NON_TEACHING = 'non_teaching';

    protected $fillable = ['academic_session_id', 'school_term_id', 'day_of_week', 'label', 'starts_at', 'ends_at', 'block_type', 'sequence', 'is_active'];

    /** @return BelongsTo<SchoolTerm, $this> */
    public function schoolTerm(): BelongsTo
    {
        return $this->belongsTo(SchoolTerm::class);
    }

    /** @return BelongsTo<AcademicSession, $this> */
    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    /** @return HasMany<TimetableEntry, $this> */
    public function entries(): HasMany
    {
        return $this->hasMany(TimetableEntry::class);
    }

    protected function casts(): array
    {
        return ['day_of_week' => 'integer', 'sequence' => 'integer', 'is_active' => 'boolean'];
    }
}
