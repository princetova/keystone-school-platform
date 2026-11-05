<?php

namespace App\Http\Requests\Academics;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAcademicOfferingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-academic-enrollment') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'academic_session_id' => ['required', 'integer', Rule::exists('academic_sessions', 'id')],
            'school_grade_id' => ['required', 'integer', Rule::exists('school_grades', 'id')->where('is_active', true)],
            'subject_id' => ['required', 'integer', Rule::exists('subjects', 'id')->where('is_active', true)],
        ];
    }
}
