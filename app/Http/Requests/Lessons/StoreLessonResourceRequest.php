<?php

namespace App\Http\Requests\Lessons;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLessonResourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['resource' => ['nullable', 'file', 'max:20480', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,png,jpg,jpeg,webp'], 'external_url' => ['nullable', 'url:http,https', 'max:2048', Rule::requiredIf(fn (): bool => ! $this->hasFile('resource'))]];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator): void {
            if ($this->hasFile('resource') && $this->filled('external_url')) {
                $validator->errors()->add('resource', 'Choose a file or an external HTTPS link, not both.');
            }
        });
    }
}
