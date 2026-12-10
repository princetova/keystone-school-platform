<?php

namespace App\Http\Requests\Assignments;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubmissionAttachmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return ['attachment' => ['required', 'file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png']];
    }
}
