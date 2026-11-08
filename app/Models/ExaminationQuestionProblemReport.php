<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** @property int $question_index @property string $category @property string|null $explanation */
class ExaminationQuestionProblemReport extends Model
{
    protected $fillable = ['examination_attempt_id', 'question_index', 'category', 'explanation'];

    protected function casts(): array
    {
        return ['question_index' => 'integer'];
    }
}
