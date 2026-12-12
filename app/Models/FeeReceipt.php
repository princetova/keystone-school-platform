<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** @property CarbonInterface $issued_at */
class FeeReceipt extends Model
{
    public $timestamps = false;

    protected $fillable = ['receipt_number', 'fee_payment_id', 'issued_by_user_id', 'issued_at'];

    /** @return BelongsTo<FeePayment, $this> */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(FeePayment::class, 'fee_payment_id');
    }

    protected function casts(): array
    {
        return ['issued_at' => 'immutable_datetime'];
    }
}
