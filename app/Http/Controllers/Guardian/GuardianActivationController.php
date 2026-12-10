<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Models\GuardianActivationCredential;
use App\Models\GuardianRecord;
use App\Models\GuardianSecurityEvent;
use App\Models\GuardianStudentLink;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

final class GuardianActivationController extends Controller
{
    public function show(Request $request, string $token): Response
    {
        $credential = $this->credentialFor($token);
        $state = $this->stateFor($credential);
        $record = $credential?->guardianRecord;

        $response = Inertia::render('parent/Activation', [
            'state' => $state,
            'activation_token' => $state === 'valid' ? $token : null,
            'guardian' => $record === null ? null : [
                'masked_email' => $this->maskEmail((string) $record->email),
            ],
            'expires_at' => $state === 'valid' ? $credential?->expires_at->toIso8601String() : null,
        ])->toResponse($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }

    public function activate(Request $request, string $token): RedirectResponse
    {
        $rateKey = 'keystone:guardian-activation:'.hash('sha256', $token.'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            throw ValidationException::withMessages([
                'credential' => 'Too many activation attempts. Try again later.',
            ]);
        }
        RateLimiter::hit($rateKey, 900);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'min:1', 'max:60'],
            'last_name' => ['required', 'string', 'min:1', 'max:60'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'registered_phone' => ['required', 'string', 'regex:/\A0[0-9]{10}\z/'],
            'student_registration_number' => ['required', 'string', 'regex:/\AKS\/K[JS]\/[0-9]{2}\/[0-9]{4}\z/i'],
            'password' => ['required', 'string', 'confirmed', Password::min(12)],
        ], [
            'registered_phone.regex' => 'The registered phone must be exactly 11 numerical digits in Nigerian local format.',
            'student_registration_number.regex' => 'Enter a valid Keystone student registration number.',
        ]);

        $firstName = $this->normaliseName($validated['first_name']);
        $lastName = $this->normaliseName($validated['last_name']);
        $email = Str::lower(trim($validated['email']));
        $phone = trim($validated['registered_phone']);
        $registrationNumber = Str::upper(trim($validated['student_registration_number']));
        $tokenHash = hash('sha256', $token);

        /** @var array{user: User|null, error_field: string|null, error_message: string|null} $result */
        $result = DB::transaction(function () use (
            $request,
            $tokenHash,
            $firstName,
            $lastName,
            $email,
            $phone,
            $registrationNumber,
            $validated,
        ): array {
            $credential = GuardianActivationCredential::query()
                ->where('token_hash', $tokenHash)
                ->lockForUpdate()
                ->first();

            if ($credential === null) {
                Log::notice('Rejected an invalid guardian activation credential.', [
                    'fingerprint' => substr($tokenHash, 0, 12),
                    'ip' => $request->ip(),
                ]);

                return $this->failure('credential', 'This activation credential is invalid.');
            }

            $record = GuardianRecord::query()->whereKey($credential->guardian_record_id)->lockForUpdate()->firstOrFail();

            if ($credential->revoked_at !== null || $credential->used_at !== null || $record->user_id !== null) {
                $this->recordEvent($request, $record, 'activation_rejected_used', ['credential_id' => $credential->id]);

                return $this->failure('credential', 'This activation credential has already been used or revoked.');
            }

            if ($credential->expires_at->isPast()) {
                $this->recordEvent($request, $record, 'activation_rejected_expired', ['credential_id' => $credential->id]);

                return $this->failure('credential', 'This activation credential has expired. Ask authorized staff for a new invitation.');
            }

            $link = GuardianStudentLink::query()
                ->where('guardian_record_id', $record->id)
                ->whereNull('revoked_at')
                ->whereHas('studentRecord', fn ($query) => $query->where('registration_number', $registrationNumber))
                ->with('studentRecord:id,registration_number,parent_registered_phone')
                ->lockForUpdate()
                ->first();

            $identityMismatch = match (true) {
                ! $this->namesMatch($record->first_name, $firstName) => ['first_name', 'The first name does not match the school-authorized guardian record.'],
                ! $this->namesMatch($record->last_name, $lastName) => ['last_name', 'The last name does not match the school-authorized guardian record.'],
                $record->email === null || ! hash_equals(Str::lower((string) $record->email), $email) => ['email', 'The email does not match the school-issued invitation.'],
                ! hash_equals($record->registered_phone, $phone) => ['registered_phone', 'The phone number does not match the school-authorized guardian record.'],
                $link === null => ['student_registration_number', 'This student is not linked to the school-authorized guardian invitation.'],
                $link->studentRecord->parent_registered_phone === null || ! hash_equals($link->studentRecord->parent_registered_phone, $phone) => ['registered_phone', 'The phone number no longer matches the school-authorized student record.'],
                default => null,
            };

            if ($identityMismatch !== null) {
                $this->recordEvent($request, $record, 'activation_identity_mismatch', [
                    'credential_id' => $credential->id,
                    'field' => $identityMismatch[0],
                ]);

                return $this->failure($identityMismatch[0], $identityMismatch[1]);
            }

            if (User::query()->where('email', $email)->lockForUpdate()->exists()) {
                return $this->failure('email', 'This email already belongs to another Keystone account.');
            }

            $user = User::query()->create([
                'name' => trim($firstName.' '.$lastName),
                'email' => $email,
                'password' => Hash::make($validated['password']),
            ]);
            $user->forceFill([
                'email_verified_at' => now(),
                'can_issue_student_activations' => false,
                'can_manage_academic_enrollment' => false,
                'can_provision_teacher_accounts' => false,
                'can_manage_teaching_assignments' => false,
                'can_manage_staff_attendance' => false,
                'can_approve_examinations' => false,
                'can_manage_website_content' => false,
                'can_provision_guardian_accounts' => false,
            ])->save();

            $record->forceFill(['user_id' => $user->id, 'activated_at' => now()])->save();
            $credential->forceFill(['used_at' => now()])->save();
            GuardianActivationCredential::query()
                ->where('guardian_record_id', $record->id)
                ->whereKeyNot($credential->id)
                ->whereNull('used_at')
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);

            $this->recordEvent($request, $record, 'account_activated', [
                'credential_id' => $credential->id,
                'user_id' => $user->id,
            ], $user);

            return ['user' => $user, 'error_field' => null, 'error_message' => null];
        }, attempts: 5);

        if ($result['user'] === null) {
            throw ValidationException::withMessages([
                (string) $result['error_field'] => (string) $result['error_message'],
            ]);
        }

        RateLimiter::clear($rateKey);
        Auth::login($result['user']);
        $request->session()->regenerate();

        return to_route('parent.portal')->with('status', 'Your parent account is active. Welcome to the Keystone parent portal.');
    }

    private function credentialFor(string $token): ?GuardianActivationCredential
    {
        return GuardianActivationCredential::query()
            ->with('guardianRecord')
            ->where('token_hash', hash('sha256', $token))
            ->first();
    }

    private function stateFor(?GuardianActivationCredential $credential): string
    {
        if ($credential === null || $credential->revoked_at !== null) {
            return 'invalid';
        }
        if ($credential->used_at !== null || $credential->guardianRecord->user_id !== null) {
            return 'used';
        }
        if ($credential->expires_at->isPast()) {
            return 'expired';
        }

        return 'valid';
    }

    /** @return array{user: null, error_field: string, error_message: string} */
    private function failure(string $field, string $message): array
    {
        return ['user' => null, 'error_field' => $field, 'error_message' => $message];
    }

    private function maskEmail(string $email): string
    {
        [$local, $domain] = array_pad(explode('@', $email, 2), 2, '');

        return mb_substr($local, 0, 1).str_repeat('•', max(3, mb_strlen($local) - 1)).'@'.$domain;
    }

    private function normaliseName(string $value): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $value));
    }

    private function namesMatch(string $stored, string $submitted): bool
    {
        return hash_equals(mb_strtolower($this->normaliseName($stored)), mb_strtolower($this->normaliseName($submitted)));
    }

    /** @param array<string, int|string> $context */
    private function recordEvent(Request $request, GuardianRecord $record, string $event, array $context, ?User $actor = null): void
    {
        GuardianSecurityEvent::query()->create([
            'guardian_record_id' => $record->id,
            'actor_user_id' => $actor?->id,
            'event_type' => $event,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 1024, ''),
            'context' => $context,
            'created_at' => now(),
        ]);
    }
}
