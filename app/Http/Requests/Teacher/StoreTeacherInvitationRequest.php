<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeacherInvitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('provision-teacher-accounts') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'min:1', 'max:60'],
            'last_name' => ['required', 'string', 'min:1', 'max:60'],
            'teacher_email' => ['required', 'email:rfc', 'max:254'],
        ];
    }
}
