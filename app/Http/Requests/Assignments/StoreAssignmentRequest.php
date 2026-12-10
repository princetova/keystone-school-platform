<?php

namespace App\Http\Requests\Assignments;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'teaching_assignment_id' => ['required', 'integer', 'exists:teaching_assignments,id'],
            'term' => ['required', 'string', 'min:2', 'max:80'],
            'title' => ['required', 'string', 'min:3', 'max:180'],
            'instructions' => ['required', 'string', 'min:10', 'max:20000'],
            'maximum_marks' => ['required', 'numeric', 'min:0.01', 'max:10000'],
            'due_at' => ['required', 'date', 'after:now'],
        ];
    }
}
