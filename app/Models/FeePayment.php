<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $amount_minor
 * @property CarbonInterface $payment_date
 * @property CarbonInterface|null $verified_at
 * @property CarbonInterface|null $posted_at
 * @property CarbonInterface|null $reversed_at
 */
class FeePayment extends Model
{
    public const STATE_PENDING = 'pending_verification';

    public const STATE_VERIFIED = 'verified';

    public const STATE_POSTED = 'posted';

    public const STATE_REJECTED = 'rejected';

    public const STATE_INVESTIGATION = 'requires_investigation';

    public const STATE_REVERSED = 'reversed';

    protected $fillable = ['payment_reference', 'student_record_id', 'amount_minor', 'currency', 'payment_date', 'method', 'external_reference', 'evidence_reference', 'state', 'idempotency_key', 'recorded_by_user_id', 'verified_by_user_id', 'verified_at', 'posted_at', 'decision_reason', 'reversed_at'];

    /** @return BelongsTo<StudentRecord, $this> */
    public function studentRecord(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class);
    }

    /** @return HasMany<FeePaymentAllocation, $this> */
    public function allocations(): HasMany
    {
        return $this->hasMany(FeePaymentAllocation::class);
    }

    /** @return HasMany<FeeReceipt, $this> */
    public function receipts(): HasMany
    {
        return $this->hasMany(FeeReceipt::class);
    }

    protected function casts(): array
    {
        return ['amount_minor' => 'integer', 'payment_date' => 'immutable_date', 'verified_at' => 'immutable_datetime', 'posted_at' => 'immutable_datetime', 'reversed_at' => 'immutable_datetime'];
    }
}
