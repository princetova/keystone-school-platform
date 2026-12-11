<?php

namespace App\Http\Requests\Lessons;

class UpdateLessonRequest extends StoreLessonRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rules = parent::rules();
        unset($rules['teaching_assignment_id']);

        return $rules;
    }
}
