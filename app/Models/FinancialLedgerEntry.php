<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialLedgerEntry extends Model
{
    public $timestamps = false;

    protected $fillable = ['entry_key', 'student_record_id', 'fee_invoice_id', 'fee_payment_id', 'financial_adjustment_id', 'entry_type', 'signed_minor', 'currency', 'created_by_user_id', 'created_at'];

    /** @return BelongsTo<StudentRecord, $this> */
    public function studentRecord(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class);
    }

    protected function casts(): array
    {
        return ['signed_minor' => 'integer', 'created_at' => 'immutable_datetime'];
    }
}
