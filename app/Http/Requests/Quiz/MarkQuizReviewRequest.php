<?php

namespace App\Http\Requests\Quiz;

use Illuminate\Foundation\Http\FormRequest;

class MarkQuizReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /** @return array<string,mixed> */
    public function rules(): array
    {
        return ['marked' => ['required', 'boolean']];
    }
}
