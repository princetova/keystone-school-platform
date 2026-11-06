<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** @property int $id @property int $examination_question_id @property string $option_key @property int $sequence @property string $content */
class ExaminationQuestionOption extends Model
{
    protected $fillable = ['examination_question_id', 'option_key', 'sequence', 'content'];

    /** @return BelongsTo<ExaminationQuestion, $this> */
    public function examinationQuestion(): BelongsTo
    {
        return $this->belongsTo(ExaminationQuestion::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['sequence' => 'integer'];
    }
}
