<?php

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;

class ToggleLibraryBookmarkRequest extends FormRequest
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
            'label' => ['nullable', 'string', 'max:120'],
        ];
    }
}
