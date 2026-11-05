<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $teacher_record_id
 * @property string $token_hash
 * @property CarbonInterface $expires_at
 * @property CarbonInterface|null $used_at
 * @property CarbonInterface|null $revoked_at
 * @property-read TeacherRecord $teacherRecord
 */
class TeacherActivationCredential extends Model
{
    protected $fillable = [
        'teacher_record_id',
        'token_hash',
        'expires_at',
        'used_at',
        'revoked_at',
        'issued_by_user_id',
    ];

    /** @return BelongsTo<TeacherRecord, $this> */
    public function teacherRecord(): BelongsTo
    {
        return $this->belongsTo(TeacherRecord::class);
    }

    /** @return BelongsTo<User, $this> */
    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_user_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'expires_at' => 'immutable_datetime',
            'used_at' => 'immutable_datetime',
            'revoked_at' => 'immutable_datetime',
        ];
    }
}
