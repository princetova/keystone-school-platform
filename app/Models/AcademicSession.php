<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property CarbonImmutable|null $starts_on
 * @property CarbonImmutable|null $ends_on
 * @property int|null $current_marker
 */
class AcademicSession extends Model
{
    protected $fillable = [
        'name',
        'starts_on',
        'ends_on',
        'current_marker',
        'created_by_user_id',
        'updated_by_user_id',
    ];

    /** @return HasMany<AcademicOffering, $this> */
    public function offerings(): HasMany
    {
        return $this->hasMany(AcademicOffering::class);
    }

    /** @return HasMany<StudentEnrollment, $this> */
    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    /** @return HasMany<SchoolTerm, $this> */
    public function terms(): HasMany
    {
        return $this->hasMany(SchoolTerm::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'starts_on' => 'immutable_date',
            'ends_on' => 'immutable_date',
            'current_marker' => 'integer',
        ];
    }
}
