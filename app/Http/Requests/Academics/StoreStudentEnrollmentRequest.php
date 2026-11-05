<?php

namespace App\Http\Requests\Academics;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-academic-enrollment') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'student_record_id' => ['required', 'integer', Rule::exists('student_records', 'id')->whereNotNull('registration_number')],
            'academic_session_id' => ['required', 'integer', Rule::exists('academic_sessions', 'id')],
            'school_grade_id' => ['required', 'integer', Rule::exists('school_grades', 'id')->where('is_active', true)],
            'effective_on' => ['nullable', 'date'],
            'reason' => ['nullable', 'string', 'max:500'],
        ];
    }
}
