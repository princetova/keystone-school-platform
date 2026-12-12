<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeFinancialEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['student_record_id', 'fee_invoice_id', 'fee_payment_id', 'actor_user_id', 'action', 'context', 'created_at'];

    protected function casts(): array
    {
        return ['context' => 'array', 'created_at' => 'immutable_datetime'];
    }
}
