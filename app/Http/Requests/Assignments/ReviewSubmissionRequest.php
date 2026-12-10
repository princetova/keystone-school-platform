<?php

namespace App\Http\Requests\Assignments;

use Illuminate\Foundation\Http\FormRequest;

class ReviewSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'feedback' => ['nullable', 'string', 'max:10000'],
            'awarded_marks' => ['nullable', 'numeric', 'min:0', 'max:10000'],
        ];
    }
}
