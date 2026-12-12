<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $total_minor
 * @property CarbonInterface|null $due_date
 * @property CarbonInterface|null $issued_at
 * @property CarbonInterface|null $voided_at
 */
class FeeInvoice extends Model
{
    public const STATE_DRAFT = 'draft';

    public const STATE_ISSUED = 'issued';

    public const STATE_VOID = 'void';

    public const STATE_SUPERSEDED = 'superseded';

    protected $fillable = ['invoice_number', 'student_record_id', 'academic_session_id', 'school_term_id', 'currency', 'total_minor', 'state', 'due_date', 'idempotency_key', 'created_by_user_id', 'issued_by_user_id', 'issued_at', 'voided_at', 'void_reason'];

    /** @return BelongsTo<StudentRecord, $this> */
    public function studentRecord(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class);
    }

    /** @return HasMany<FeeInvoiceItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(FeeInvoiceItem::class);
    }

    /** @return HasMany<FinancialAdjustment, $this> */
    public function adjustments(): HasMany
    {
        return $this->hasMany(FinancialAdjustment::class);
    }

    /** @return HasMany<FeePaymentAllocation, $this> */
    public function allocations(): HasMany
    {
        return $this->hasMany(FeePaymentAllocation::class);
    }

    protected function casts(): array
    {
        return ['total_minor' => 'integer', 'due_date' => 'immutable_date', 'issued_at' => 'immutable_datetime', 'voided_at' => 'immutable_datetime'];
    }
}
