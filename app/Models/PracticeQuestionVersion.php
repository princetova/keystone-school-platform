<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** @property int $id @property int $practice_question_id @property int $version_number @property string $prompt @property string|null $explanation @property string $correct_option_key */
class PracticeQuestionVersion extends Model
{
    protected $fillable = ['practice_question_id', 'version_number', 'prompt', 'explanation', 'correct_option_key', 'created_by_user_id'];

    /** @return BelongsTo<PracticeQuestion, $this> */
    public function question(): BelongsTo
    {
        return $this->belongsTo(PracticeQuestion::class, 'practice_question_id');
    }

    /** @return HasMany<PracticeQuestionOption, $this> */
    public function options(): HasMany
    {
        return $this->hasMany(PracticeQuestionOption::class)->orderBy('sequence');
    }

    protected function casts(): array
    {
        return ['version_number' => 'integer'];
    }
}
