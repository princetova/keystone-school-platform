<?php

namespace App\Http\Requests\Assignments;

use Illuminate\Foundation\Http\FormRequest;

class SaveSubmissionDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return ['typed_response' => ['nullable', 'string', 'max:20000']];
    }
}
