<?php

namespace App\Http\Requests\Academics;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CorrectStudentEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-academic-enrollment') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'school_grade_id' => ['required', 'integer', Rule::exists('school_grades', 'id')->where('is_active', true)],
            'reason' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }
}
