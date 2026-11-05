<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string|null $code
 * @property bool $is_active
 */
class Subject extends Model
{
    protected $fillable = [
        'name',
        'code',
        'is_active',
        'created_by_user_id',
    ];

    /** @return HasMany<AcademicOffering, $this> */
    public function offerings(): HasMany
    {
        return $this->hasMany(AcademicOffering::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
