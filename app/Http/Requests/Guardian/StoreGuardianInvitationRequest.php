<?php

namespace App\Http\Requests\Guardian;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreGuardianInvitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('provision-guardian-accounts');
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'min:1', 'max:60'],
            'last_name' => ['required', 'string', 'min:1', 'max:60'],
            'guardian_email' => ['required', 'email:rfc', 'max:254'],
            'registered_phone' => ['required', 'regex:/^0[0-9]{10}$/'],
            'student_registration_number' => ['required', 'regex:/^KS\/(KJ|KS)\/[0-9]{2}\/[0-9]{4}$/'],
        ];
    }
}
