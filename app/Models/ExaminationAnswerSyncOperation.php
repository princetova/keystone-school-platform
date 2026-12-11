<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;

/** @property CarbonImmutable|null $server_saved_at */
class ExaminationAnswerSyncOperation extends Model
{
    public const STATE_RECEIVED = 'received';

    public const STATE_ACKNOWLEDGED = 'acknowledged';

    public const STATE_STALE = 'stale';

    public const STATE_REJECTED = 'rejected';

    protected $fillable = [
        'examination_attempt_id',
        'operation_id',
        'question_index',
        'client_sequence',
        'payload_hash',
        'state',
        'failure_reason',
        'server_saved_at',
    ];

    protected function casts(): array
    {
        return [
            'question_index' => 'integer',
            'client_sequence' => 'integer',
            'server_saved_at' => 'immutable_datetime',
        ];
    }
}
