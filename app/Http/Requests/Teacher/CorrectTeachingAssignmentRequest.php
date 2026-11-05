<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CorrectTeachingAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-teaching-assignments') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'academic_offering_id' => ['required', 'integer', Rule::exists('academic_offerings', 'id')],
            'reason' => ['required', 'string', 'min:3', 'max:500'],
        ];
    }
}
