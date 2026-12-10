<?php

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;

class SaveLibraryProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'chapter_id' => ['required', 'integer', 'exists:library_chapters,id'],
            'position' => ['nullable', 'integer', 'min:0'],
            'progress_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
