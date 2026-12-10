<?php

namespace App\Http\Requests\Quiz;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StartQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /** @return array<string,mixed> */
    public function rules(): array
    {
        return [
            'mode' => ['required', Rule::in(['quiz_quick', 'quiz_topic', 'quiz_timed'])],
            'subject_id' => ['required', 'integer'],
            'topic' => ['nullable', 'string', 'max:160'],
            'question_count' => ['required', 'integer', 'min:3', 'max:20'],
            'duration_seconds' => ['nullable', Rule::in([300, 600, 900])],
        ];
    }
}
