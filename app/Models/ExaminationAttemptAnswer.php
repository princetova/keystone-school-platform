<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * @property int $question_index
 * @property string $question_type
 * @property string|null $objective_option_key
 * @property string|null $theory_text
 * @property array<int, array{points: array<int, array{x: float, y: float, pressure: float, time: int}>}>|null $handwriting_strokes
 * @property int $client_sequence
 * @property CarbonImmutable $server_saved_at
 */
class ExaminationAttemptAnswer extends Model
{
    protected $fillable = ['examination_attempt_id', 'question_index', 'question_type', 'objective_option_key', 'theory_text', 'handwriting_strokes', 'client_sequence', 'server_saved_at'];

    protected static function booted(): void
    {
        $assertMutable = static function (ExaminationAttemptAnswer $answer): void {
            if ($answer->attempt()->value('status') === ExaminationAttempt::STATUS_SUBMITTED) {
                throw new LogicException('Submitted examination answers are immutable.');
            }
        };

        static::creating($assertMutable);
        static::updating($assertMutable);
        static::deleting($assertMutable);
    }

    /** @return BelongsTo<ExaminationAttempt, $this> */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExaminationAttempt::class, 'examination_attempt_id');
    }

    protected function casts(): array
    {
        return ['question_index' => 'integer', 'client_sequence' => 'integer', 'handwriting_strokes' => 'array', 'server_saved_at' => 'immutable_datetime'];
    }
}
