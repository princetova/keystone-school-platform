<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuardianSecurityEvent extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'guardian_record_id',
        'actor_user_id',
        'event_type',
        'ip_address',
        'user_agent',
        'context',
        'created_at',
    ];

    protected static function booted(): void
    {
        static::updating(fn () => throw new \LogicException('Guardian security events are immutable.'));
        static::deleting(fn () => throw new \LogicException('Guardian security events are immutable.'));
    }

    /** @return BelongsTo<GuardianRecord, $this> */
    public function guardianRecord(): BelongsTo
    {
        return $this->belongsTo(GuardianRecord::class);
    }

    /** @return BelongsTo<User, $this> */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'context' => 'array',
            'created_at' => 'immutable_datetime',
        ];
    }
}
