<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeePaymentAllocation extends Model
{
    public $timestamps = false;

    protected $fillable = ['fee_payment_id', 'fee_invoice_id', 'amount_minor', 'allocated_by_user_id', 'created_at'];

    /** @return BelongsTo<FeePayment, $this> */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(FeePayment::class, 'fee_payment_id');
    }

    /** @return BelongsTo<FeeInvoice, $this> */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(FeeInvoice::class, 'fee_invoice_id');
    }

    protected function casts(): array
    {
        return ['amount_minor' => 'integer', 'created_at' => 'immutable_datetime'];
    }
}
