<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A school-verified guardian identity record. It does not itself grant access.
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $first_name
 * @property string $last_name
 * @property string|null $email
 * @property string $registered_phone
 * @property CarbonInterface $verified_at
 * @property int|null $verified_by_user_id
 * @property CarbonInterface|null $activated_at
 */
class GuardianRecord extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'registered_phone',
        'verified_at',
        'verified_by_user_id',
        'activated_at',
    ];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<User, $this> */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_user_id');
    }

    /** @return HasMany<GuardianStudentLink, $this> */
    public function studentLinks(): HasMany
    {
        return $this->hasMany(GuardianStudentLink::class);
    }

    /** @return HasMany<GuardianActivationCredential, $this> */
    public function activationCredentials(): HasMany
    {
        return $this->hasMany(GuardianActivationCredential::class);
    }

    /** @return HasMany<GuardianSecurityEvent, $this> */
    public function securityEvents(): HasMany
    {
        return $this->hasMany(GuardianSecurityEvent::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'verified_at' => 'immutable_datetime',
            'activated_at' => 'immutable_datetime',
        ];
    }
}
