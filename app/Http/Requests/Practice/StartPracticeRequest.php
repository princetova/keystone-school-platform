<?php

namespace App\Http\Requests\Practice;

use Illuminate\Foundation\Http\FormRequest;

class StartPracticeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'subject_id' => ['required', 'integer'],
            'topic' => ['nullable', 'string', 'max:160'],
            'difficulty' => ['nullable', 'in:easy,medium,hard'],
            'collection_name' => ['nullable', 'string', 'max:160'],
            'question_count' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }
}
