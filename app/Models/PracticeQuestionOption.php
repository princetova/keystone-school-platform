<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** @property int $id @property int $practice_question_version_id @property string $option_key @property int $sequence @property string $content */
class PracticeQuestionOption extends Model
{
    protected $fillable = ['practice_question_version_id', 'option_key', 'sequence', 'content'];

    /** @return BelongsTo<PracticeQuestionVersion, $this> */
    public function version(): BelongsTo
    {
        return $this->belongsTo(PracticeQuestionVersion::class, 'practice_question_version_id');
    }

    protected function casts(): array
    {
        return ['sequence' => 'integer'];
    }
}
