<?php

namespace App\Http\Requests\Lessons;

use Illuminate\Foundation\Http\FormRequest;

class ReviewLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['feedback' => ['required', 'string', 'min:3', 'max:10000']];
    }
}
