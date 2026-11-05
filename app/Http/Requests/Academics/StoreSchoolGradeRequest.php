<?php

namespace App\Http\Requests\Academics;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSchoolGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-academic-enrollment') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80', Rule::unique('school_grades', 'name')],
            'code' => ['nullable', 'string', 'max:32', Rule::unique('school_grades', 'code')],
            'sort_order' => ['nullable', 'integer', 'between:0,65535'],
        ];
    }
}
