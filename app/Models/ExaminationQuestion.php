<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $examination_draft_id
 * @property int|null $parent_question_id
 * @property string $question_type
 * @property int $sequence
 * @property string $number_label
 * @property string $prompt
 * @property string $marks
 * @property string|null $correct_option_key
 * @property string $source
 * @property string|null $import_warning
 * @property-read ExaminationDraft $examinationDraft
 */
class ExaminationQuestion extends Model
{
    public const TYPE_OBJECTIVE = 'objective';

    public const TYPE_THEORY = 'theory';

    protected $fillable = ['examination_draft_id', 'parent_question_id', 'question_type', 'sequence', 'number_label', 'prompt', 'marks', 'correct_option_key', 'source', 'import_warning'];

    /** @return BelongsTo<ExaminationDraft, $this> */
    public function examinationDraft(): BelongsTo
    {
        return $this->belongsTo(ExaminationDraft::class);
    }

    /** @return BelongsTo<ExaminationQuestion, $this> */
    public function parentQuestion(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_question_id');
    }

    /** @return HasMany<ExaminationQuestion, $this> */
    public function subquestions(): HasMany
    {
        return $this->hasMany(self::class, 'parent_question_id')->orderBy('sequence');
    }

    /** @return HasMany<ExaminationQuestionOption, $this> */
    public function options(): HasMany
    {
        return $this->hasMany(ExaminationQuestionOption::class)->orderBy('sequence');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['parent_question_id' => 'integer', 'sequence' => 'integer', 'marks' => 'decimal:2'];
    }
}
