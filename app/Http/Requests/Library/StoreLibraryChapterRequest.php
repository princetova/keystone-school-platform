<?php

namespace App\Http\Requests\Library;

use Illuminate\Foundation\Http\FormRequest;

class StoreLibraryChapterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasVerifiedEmail() && $this->user()->can_manage_learning_library;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'chapter_number' => ['required', 'integer', 'min:1', 'max:999'],
            'title' => ['required', 'string', 'min:2', 'max:180'],
            'body' => ['required', 'string', 'min:20', 'max:500000'],
        ];
    }
}
