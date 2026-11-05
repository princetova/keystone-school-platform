<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An explicitly authorized guardian-to-student relationship.
 *
 * @property int $id
 * @property int $guardian_record_id
 * @property int $student_record_id
 * @property CarbonInterface $authorized_at
 * @property int|null $authorized_by_user_id
 * @property CarbonInterface|null $revoked_at
 */
class GuardianStudentLink extends Model
{
    protected $fillable = [
        'guardian_record_id',
        'student_record_id',
        'authorized_at',
        'authorized_by_user_id',
        'revoked_at',
    ];

    /** @return BelongsTo<GuardianRecord, $this> */
    public function guardianRecord(): BelongsTo
    {
        return $this->belongsTo(GuardianRecord::class);
    }

    /** @return BelongsTo<StudentRecord, $this> */
    public function studentRecord(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class);
    }

    /** @return BelongsTo<User, $this> */
    public function authorizedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'authorized_by_user_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'authorized_at' => 'immutable_datetime',
            'revoked_at' => 'immutable_datetime',
        ];
    }
}
