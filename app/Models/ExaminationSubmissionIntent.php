<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;

/** @property CarbonImmutable|null $resolved_at */
class ExaminationSubmissionIntent extends Model
{
    protected $fillable = ['examination_attempt_id', 'intent_id', 'state', 'failure_reason', 'receipt_code', 'requested_at', 'resolved_at'];

    protected function casts(): array
    {
        return ['requested_at' => 'immutable_datetime', 'resolved_at' => 'immutable_datetime'];
    }
}
