<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/**
 * @property int $revision_number
 * @property string $reason
 * @property array<string, mixed> $snapshot
 * @property CarbonImmutable $created_at
 */
class ExaminationDraftRevision extends Model
{
    public $timestamps = false;

    protected $fillable = ['examination_draft_id', 'revision_number', 'reason', 'snapshot', 'created_by_user_id', 'created_at'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Examination revisions are immutable.'));
        static::deleting(fn () => throw new LogicException('Examination revisions are immutable.'));
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['revision_number' => 'integer', 'snapshot' => 'array', 'created_at' => 'immutable_datetime'];
    }
}
