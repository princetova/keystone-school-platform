<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialAdjustment extends Model
{
    public const STATE_PENDING = 'pending';

    public const STATE_APPROVED = 'approved';

    public const STATE_REJECTED = 'rejected';

    public const STATE_REVERSED = 'reversed';

    protected $fillable = ['fee_invoice_id', 'kind', 'amount_minor', 'currency', 'state', 'reason', 'requested_by_user_id', 'approved_by_user_id', 'approved_at', 'reversed_at'];

    /** @return BelongsTo<FeeInvoice, $this> */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(FeeInvoice::class, 'fee_invoice_id');
    }

    protected function casts(): array
    {
        return ['amount_minor' => 'integer', 'approved_at' => 'immutable_datetime', 'reversed_at' => 'immutable_datetime'];
    }
}
