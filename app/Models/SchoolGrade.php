<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string|null $code
 * @property int|null $sort_order
 * @property bool $is_active
 */
class SchoolGrade extends Model
{
    protected $fillable = [
        'name',
        'code',
        'sort_order',
        'is_active',
        'created_by_user_id',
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

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
