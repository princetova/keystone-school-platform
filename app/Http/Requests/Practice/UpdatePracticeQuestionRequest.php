<?php

namespace App\Http\Requests\Practice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePracticeQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-practice-questions') === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'school_grade_id' => ['required', 'integer', 'exists:school_grades,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'topic' => ['required', 'string', 'max:160'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'question_type' => ['required', Rule::in(['objective'])],
            'collection_name' => ['required', 'string', 'max:160'],
            'source_type' => ['required', Rule::in(['keystone_original', 'verified_past_question'])],
            'source_label' => ['required', 'string', 'max:180'],
            'source_reference' => ['nullable', 'string', 'max:500'],
            'rights_verified' => ['required', 'boolean'],
            'prompt' => ['required', 'string', 'max:10000'],
            'explanation' => ['nullable', 'string', 'max:20000'],
            'correct_option_key' => ['required', 'string', 'max:8'],
            'options' => ['required', 'array', 'min:2', 'max:8'],
            'options.*.option_key' => ['required', 'string', 'max:8', 'distinct'],
            'options.*.content' => ['required', 'string', 'max:5000'],
        ];
    }
}
