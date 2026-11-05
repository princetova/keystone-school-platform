<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTeachingAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-teaching-assignments') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'teacher_record_id' => [
                'required',
                'integer',
                Rule::exists('teacher_records', 'id')->whereNull('deactivated_at'),
            ],
            'academic_offering_id' => ['required', 'integer', Rule::exists('academic_offerings', 'id')],
            'reason' => ['nullable', 'string', 'max:500'],
        ];
    }
}
