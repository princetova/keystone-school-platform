<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/** @property CarbonImmutable $created_at */
class ExaminationResultEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'examination_result_version_id', 'actor_user_id', 'event_type',
        'from_status', 'to_status', 'context', 'created_at',
    ];

    protected static function booted(): void
    {
        static::updating(fn (): never => throw new LogicException('Result audit events are immutable.'));
        static::deleting(fn (): never => throw new LogicException('Result audit events are immutable.'));
    }

    /** @return BelongsTo<ExaminationResultVersion, $this> */
    public function resultVersion(): BelongsTo
    {
        return $this->belongsTo(ExaminationResultVersion::class, 'examination_result_version_id');
    }

    /** @return BelongsTo<User, $this> */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    protected function casts(): array
    {
        return ['context' => 'array', 'created_at' => 'immutable_datetime'];
    }
}
