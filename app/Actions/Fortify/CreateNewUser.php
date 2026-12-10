<?php

namespace App\Actions\Fortify;

use App\Models\AdmissionsApplicantProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

/**
 * Every public Fortify registration is strictly an ADMISSIONS APPLICANT account.
 * School memberships/roles must be granted by separate, verified workflows.
 */
class CreateNewUser implements CreatesNewUsers
{
    /**
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        $ip = (string) request()->ip();
        $rateKey = 'keystone:applicant:register:'.hash('sha256', $ip);
        if (RateLimiter::tooManyAttempts($rateKey, 8)) {
            throw ValidationException::withMessages([
                'email' => 'Too many registration attempts. Try again later.',
            ]);
        }
        RateLimiter::hit($rateKey, 600);

        $input['email'] = Str::lower(trim((string) ($input['email'] ?? '')));
        $input['name'] = trim((string) ($input['name'] ?? ''));

        Validator::make($input, [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(12)],
            'registration_intent' => ['required', 'in:admissions'],
            'applicant_account_acknowledged' => ['accepted'],
        ])->validate();

        // Both writes succeed, or neither does. NEVER trust role-like input.
        return DB::transaction(function () use ($input): User {
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => Hash::make($input['password']),
            ]);

            $user->forceFill([
                'can_approve_examinations' => false,
                'can_manage_website_content' => false,
                'can_access_administrative_portal' => false,
            ])->save();

            AdmissionsApplicantProfile::create(['user_id' => $user->id]);

            return $user;
        });
    }
}
