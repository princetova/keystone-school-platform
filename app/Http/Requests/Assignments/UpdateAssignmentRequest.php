<?php

namespace App\Http\Requests\Assignments;

class UpdateAssignmentRequest extends StoreAssignmentRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        $rules = parent::rules();
        unset($rules['teaching_assignment_id']);

        return $rules;
    }
}
