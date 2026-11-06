<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\StudentActivationCredential;
use App\Models\StudentRecord;
use App\Models\StudentSecurityEvent;
use App\Models\User;
use App\Support\StudentRegistrationNumber;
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

final class StudentActivationController extends Controller
{
    public function show(Request $request, string $token): Response
    {
        $credential = $this->credentialFor($token);
        $state = $this->stateFor($credential);
        $record = $credential?->studentRecord;

        $response = Inertia::render('student/Activation', [
            'state' => $state,
            'activationToken' => $state === 'valid' ? $token : null,
            'student' => $record === null ? null : [
                'maskedEmail' => $this->maskEmail($record->email),
            ],
            'expiresAt' => $state === 'valid' ? $credential?->expires_at->toIso8601String() : null,
        ])->toResponse($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }

    public function activate(Request $request, string $token): RedirectResponse
    {
        $rateKey = 'keystone:student-activation:'.hash('sha256', $token.'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            throw ValidationException::withMessages([
                'credential' => 'Too many activation attempts. Try again later.',
            ]);
        }
        RateLimiter::hit($rateKey, 900);

        $request->merge([
            'registration_number' => StudentRegistrationNumber::normalize((string) $request->input('registration_number')),
        ]);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'min:1', 'max:60'],
            'last_name' => ['required', 'string', 'min:1', 'max:60'],
            'registration_number' => ['required', 'string', 'regex:/\AKS\/K[JS]\/\d{2}\/\d{4}\z/'],
            'parent_registered_phone' => ['required', 'string', 'regex:/\A0[0-9]{10}\z/'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'password' => ['required', 'string', 'confirmed', Password::min(12)],
        ], [
            'registration_number.regex' => 'Enter a registration number in the format KS/KJ/YY/NNNN or KS/KS/YY/NNNN.',
            'parent_registered_phone.regex' => 'The parent phone number must be exactly 11 numerical digits in Nigerian local format.',
        ]);
        $firstName = $this->normaliseName($validated['first_name']);
        $lastName = $this->normaliseName($validated['last_name']);
        $registrationNumber = $validated['registration_number'];
        $parentPhone = $validated['parent_registered_phone'];
        $email = Str::lower(trim($validated['email']));
        $tokenHash = hash('sha256', $token);

        /** @var array{user: User|null, error_field: string|null, error_message: string|null} $result */
        $result = DB::transaction(function () use (
            $request,
            $tokenHash,
            $firstName,
            $lastName,
            $registrationNumber,
            $parentPhone,
            $email,
            $validated,
        ): array {
            $credential = StudentActivationCredential::query()
                ->where('token_hash', $tokenHash)
                ->lockForUpdate()
                ->first();

            if ($credential === null) {
                Log::notice('Rejected an invalid student activation credential.', [
                    'fingerprint' => substr($tokenHash, 0, 16),
                    'ip' => $request->ip(),
                ]);

                return ['user' => null, 'error_field' => 'credential', 'error_message' => 'This activation credential is invalid.'];
            }

            $record = StudentRecord::query()->whereKey($credential->student_record_id)->lockForUpdate()->firstOrFail();

            if ($credential->used_at !== null || $record->user_id !== null || $record->activated_at !== null) {
                $this->recordEvent($request, $record, 'activation_reuse_blocked', ['credential_id' => $credential->id]);

                return ['user' => null, 'error_field' => 'credential', 'error_message' => 'This activation credential has already been used.'];
            }

            if ($credential->revoked_at !== null) {
                $this->recordEvent($request, $record, 'activation_revoked_credential_blocked', ['credential_id' => $credential->id]);

                return ['user' => null, 'error_field' => 'credential', 'error_message' => 'This activation credential is no longer valid.'];
            }

            if ($credential->expires_at->isPast()) {
                $this->recordEvent($request, $record, 'activation_expired_credential_blocked', ['credential_id' => $credential->id]);

                return ['user' => null, 'error_field' => 'credential', 'error_message' => 'This activation credential has expired.'];
            }

            $identityMismatch = match (true) {
                ! $this->namesMatch($record->first_name, $firstName) => ['first_name', 'The first name does not match the school-authorized record.'],
                ! $this->namesMatch($record->last_name, $lastName) => ['last_name', 'The last name does not match the school-authorized record.'],
                $record->registration_number === null || ! hash_equals($record->registration_number, $registrationNumber) => ['registration_number', 'The registration number does not match the school-authorized record.'],
                $record->parent_registered_phone === null || ! hash_equals($record->parent_registered_phone, $parentPhone) => ['parent_registered_phone', 'The parent phone number does not match the school-authorized record.'],
                ! hash_equals($record->email, $email) => ['email', 'Use the email address connected to this verified student record.'],
                default => null,
            };

            if ($identityMismatch !== null) {
                $this->recordEvent($request, $record, 'activation_identity_mismatch_blocked', ['credential_id' => $credential->id]);

                return ['user' => null, 'error_field' => $identityMismatch[0], 'error_message' => $identityMismatch[1]];
            }

            if (User::query()->where('email', $email)->exists()) {
                $this->recordEvent($request, $record, 'activation_duplicate_account_blocked', ['credential_id' => $credential->id]);

                return ['user' => null, 'error_field' => 'email', 'error_message' => 'An account already uses this email address. Contact the school for help.'];
            }

            $consumed = StudentActivationCredential::query()
                ->whereKey($credential->id)
                ->whereNull('used_at')
                ->whereNull('revoked_at')
                ->where('expires_at', '>', now())
                ->update(['used_at' => now(), 'updated_at' => now()]);
            if ($consumed !== 1) {
                $this->recordEvent($request, $record, 'activation_concurrent_use_blocked', ['credential_id' => $credential->id]);

                return ['user' => null, 'error_field' => 'credential', 'error_message' => 'This activation credential is no longer available.'];
            }

            $user = new User;
            $user->name = trim($record->first_name.' '.$record->last_name);
            $user->email = $record->email;
            $user->password = Hash::make($validated['password']);
            // The one-time link was delivered to the staff-verified address.
            $user->email_verified_at = now();
            $user->can_issue_student_activations = false;
            $user->can_approve_examinations = false;
            $user->save();

            $record->user_id = $user->id;
            $record->activated_at = now();
            $record->save();

            $this->recordEvent($request, $record, 'student_account_activated', [
                'credential_id' => $credential->id,
                'user_id' => $user->id,
            ], $user);

            return ['user' => $user, 'error_field' => null, 'error_message' => null];
        }, attempts: 3);

        if ($result['user'] === null) {
            throw ValidationException::withMessages([
                $result['error_field'] ?? 'credential' => $result['error_message'] ?? 'This activation credential is not available.',
            ]);
        }

        $user = $result['user'];

        RateLimiter::clear($rateKey);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('student.portal')->with('status', 'Your student account is active.');
    }

    private function credentialFor(string $token): ?StudentActivationCredential
    {
        return StudentActivationCredential::query()
            ->with('studentRecord')
            ->where('token_hash', hash('sha256', $token))
            ->first();
    }

    private function stateFor(?StudentActivationCredential $credential): string
    {
        if ($credential === null || $credential->revoked_at !== null) {
            return 'invalid';
        }
        if ($credential->used_at !== null || $credential->studentRecord->user_id !== null) {
            return 'used';
        }
        if ($credential->expires_at->isPast()) {
            return 'expired';
        }

        return 'valid';
    }

    private function maskEmail(string $email): string
    {
        [$local, $domain] = array_pad(explode('@', $email, 2), 2, '');
        $visible = mb_substr($local, 0, 1);

        return $visible.str_repeat('•', max(3, mb_strlen($local) - 1)).'@'.$domain;
    }

    private function normaliseName(string $value): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $value));
    }

    private function namesMatch(?string $stored, string $submitted): bool
    {
        return $stored !== null
            && hash_equals(mb_strtolower($this->normaliseName($stored)), mb_strtolower($this->normaliseName($submitted)));
    }

    /** @param array<string, int|string> $context */
    private function recordEvent(Request $request, StudentRecord $record, string $event, array $context, ?User $actor = null): void
    {
        StudentSecurityEvent::create([
            'student_record_id' => $record->id,
            'actor_user_id' => $actor?->id,
            'event_type' => $event,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 1024, ''),
            'context' => $context,
        ]);
    }
}
