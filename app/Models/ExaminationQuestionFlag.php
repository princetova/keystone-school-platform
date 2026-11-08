<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** @property int $question_index @property bool $marked_for_review */
class ExaminationQuestionFlag extends Model
{
    public $timestamps = false;

    protected $fillable = ['examination_attempt_id', 'question_index', 'marked_for_review', 'updated_at'];

    protected function casts(): array
    {
        return ['question_index' => 'integer', 'marked_for_review' => 'boolean', 'updated_at' => 'immutable_datetime'];
    }
}
