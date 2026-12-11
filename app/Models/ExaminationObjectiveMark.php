<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** @property int $question_index @property string|null $answer_option_key @property string $correct_option_key */
class ExaminationObjectiveMark extends Model
{
    protected $fillable = [
        'examination_marking_run_id',
        'examination_attempt_answer_id',
        'question_index',
        'answer_option_key',
        'correct_option_key',
        'awarded_marks',
        'maximum_marks',
        'outcome',
    ];

    protected function casts(): array
    {
        return [
            'question_index' => 'integer',
            'awarded_marks' => 'decimal:2',
            'maximum_marks' => 'decimal:2',
        ];
    }
}
