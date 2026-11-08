<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use LogicException;

/**
 * @property int $id
 * @property int $examination_draft_id
 * @property int $version_number
 * @property int $draft_revision_number
 * @property array<string, mixed> $snapshot
 * @property string $content_hash
 * @property CarbonImmutable $approved_at
 * @property-read ExaminationDraft $draft
 * @property-read ExaminationSchedule|null $schedule
 */
class ExaminationApprovedVersion extends Model
{
    public $timestamps = false;

    protected $fillable = ['examination_draft_id', 'version_number', 'draft_revision_number', 'snapshot', 'content_hash', 'approved_by_user_id', 'approved_at'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Approved examination versions are immutable.'));
        static::deleting(fn () => throw new LogicException('Approved examination versions are immutable.'));
    }

    /** @return BelongsTo<ExaminationDraft, $this> */
    public function draft(): BelongsTo
    {
        return $this->belongsTo(ExaminationDraft::class, 'examination_draft_id');
    }

    /** @return HasOne<ExaminationSchedule, $this> */
    public function schedule(): HasOne
    {
        return $this->hasOne(ExaminationSchedule::class);
    }

    /** @return HasMany<ExaminationAttempt, $this> */
    public function attempts(): HasMany
    {
        return $this->hasMany(ExaminationAttempt::class);
    }

    protected function casts(): array
    {
        return ['snapshot' => 'array', 'version_number' => 'integer', 'draft_revision_number' => 'integer', 'approved_at' => 'immutable_datetime'];
    }
}
