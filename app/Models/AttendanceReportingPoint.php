<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string|null $instructions
 * @property string $timezone
 * @property string $status
 * @property string $verification_method
 * @property string|null $verifier_url
 * @property CarbonInterface|null $coverage_tested_at
 * @property string|null $coverage_notes
 * @property CarbonInterface|null $approved_at
 */
class AttendanceReportingPoint extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PILOT = 'pilot';

    public const STATUS_ACTIVE = 'active';

    protected $fillable = ['name', 'instructions', 'timezone', 'status', 'verification_method', 'verifier_url', 'coverage_tested_at', 'coverage_notes', 'approved_at', 'created_by_user_id', 'updated_by_user_id'];

    /** @return HasMany<AttendanceVerifier, $this> */
    public function verifiers(): HasMany
    {
        return $this->hasMany(AttendanceVerifier::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['coverage_tested_at' => 'immutable_datetime', 'approved_at' => 'immutable_datetime'];
    }
}
