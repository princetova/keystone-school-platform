<?php

namespace App\Http\Requests\Lessons;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasVerifiedEmail() === true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'teaching_assignment_id' => ['required', 'integer', 'exists:teaching_assignments,id'], 'term' => ['required', 'string', 'min:2', 'max:80'], 'title' => ['required', 'string', 'min:3', 'max:180'],
            'topic' => ['required', 'string', 'min:2', 'max:180'], 'subtopic' => ['nullable', 'string', 'max:180'], 'lesson_sequence' => ['nullable', 'integer', 'min:1', 'max:999'], 'estimated_duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
            'summary' => ['nullable', 'string', 'max:10000'], 'objectives' => ['nullable', 'string', 'max:10000'], 'lesson_notes' => ['nullable', 'string', 'max:30000'], 'activities' => ['nullable', 'string', 'max:20000'], 'check_for_understanding' => ['nullable', 'string', 'max:10000'], 'homework' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
