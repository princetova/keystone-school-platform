<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $practice_attempt_id
 * @property int $practice_question_id
 * @property int $practice_question_version_id
 * @property int $sequence
 * @property array<int,string> $option_order
 * @property string|null $selected_option_key
 * @property bool|null $is_correct
 * @property CarbonInterface|null $answered_at
 */
class PracticeAttemptQuestion extends Model
{
    protected $fillable = ['practice_attempt_id', 'practice_question_id', 'practice_question_version_id', 'sequence', 'option_order', 'selected_option_key', 'marked_for_review', 'is_correct', 'answered_at'];

    /** @return BelongsTo<PracticeAttempt, $this> */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(PracticeAttempt::class, 'practice_attempt_id');
    }

    /** @return BelongsTo<PracticeQuestion, $this> */
    public function question(): BelongsTo
    {
        return $this->belongsTo(PracticeQuestion::class, 'practice_question_id');
    }

    /** @return BelongsTo<PracticeQuestionVersion, $this> */
    public function version(): BelongsTo
    {
        return $this->belongsTo(PracticeQuestionVersion::class, 'practice_question_version_id');
    }

    protected function casts(): array
    {
        return ['sequence' => 'integer', 'option_order' => 'array', 'marked_for_review' => 'boolean', 'is_correct' => 'boolean', 'answered_at' => 'immutable_datetime'];
    }
}
