<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherActivationCredential;
use App\Models\TeacherRecord;
use App\Models\TeacherSecurityEvent;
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

final class TeacherActivationController extends Controller
{
    public function show(Request $request, string $token): Response
    {
        $credential = $this->credentialFor($token);
        $state = $this->stateFor($credential);
        $record = $credential?->teacherRecord;

        $response = Inertia::render('teacher/Activation', [
            'state' => $state,
            'activation_token' => $state === 'valid' ? $token : null,
            'teacher' => $record === null ? null : [
                'masked_email' => $this->maskEmail($record->email),
            ],
            'expires_at' => $state === 'valid' ? $credential?->expires_at->toIso8601String() : null,
        ])->toResponse($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }

    public function activate(Request $request, string $token): RedirectResponse
    {
        $rateKey = 'keystone:teacher-activation:'.hash('sha256', $token.'|'.$request->ip());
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
            'password' => ['required', 'string', 'confirmed', Password::min(12)],
        ]);
        $firstName = $this->normaliseName($validated['first_name']);
        $lastName = $this->normaliseName($validated['last_name']);
        $email = Str::lower(trim($validated['email']));
        $tokenHash = hash('sha256', $token);

        /** @var array{user: User|null, error_field: string|null, error_message: string|null} $result */
        $result = DB::transaction(function () use (
            $request,
            $tokenHash,
            $firstName,
            $lastName,
            $email,
            $validated,
        ): array {
            $credential = TeacherActivationCredential::query()
                ->where('token_hash', $tokenHash)
                ->lockForUpdate()
                ->first();

            if ($credential === null) {
                Log::notice('Rejected an invalid teacher activation credential.', [
                    'fingerprint' => substr($tokenHash, 0, 16),
                    'ip' => $request->ip(),
                ]);

                return ['user' => null, 'error_field' => 'credential', 'error_message' => 'This activation credential is invalid.'];
            }

            $record = TeacherRecord::query()->whereKey($credential->teacher_record_id)->lockForUpdate()->firstOrFail();

            if ($credential->used_at !== null || $record->user_id !== null || $record->activated_at !== null) {
                $this->recordEvent($request, $record, 'activation_reuse_blocked', ['credential_id' => $credential->id]);

                return ['user' => null, 'error_field' => 'credential', 'error_message' => 'This activation credential has already been used.'];
            }

            if ($credential->revoked_at !== null || $record->deactivated_at !== null) {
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
                ! hash_equals($record->email, $email) => ['email', 'Use the email address connected to this school-authorized teacher record.'],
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

            $consumed = TeacherActivationCredential::query()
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
            $user->email_verified_at = now();
            $user->can_issue_student_activations = false;
            $user->can_manage_academic_enrollment = false;
            $user->can_provision_teacher_accounts = false;
            $user->can_manage_teaching_assignments = false;
            $user->can_approve_examinations = false;
            $user->save();

            $record->user_id = $user->id;
            $record->activated_at = now();
            $record->save();

            $this->recordEvent($request, $record, 'teacher_account_activated', [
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

        RateLimiter::clear($rateKey);
        Auth::login($result['user']);
        $request->session()->regenerate();

        return to_route('teacher.portal')->with('status', 'Your teacher account is active.');
    }

    private function credentialFor(string $token): ?TeacherActivationCredential
    {
        return TeacherActivationCredential::query()
            ->with('teacherRecord')
            ->where('token_hash', hash('sha256', $token))
            ->first();
    }

    private function stateFor(?TeacherActivationCredential $credential): string
    {
        if ($credential === null || $credential->revoked_at !== null || $credential->teacherRecord->deactivated_at !== null) {
            return 'invalid';
        }
        if ($credential->used_at !== null || $credential->teacherRecord->user_id !== null) {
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
    private function recordEvent(Request $request, TeacherRecord $record, string $event, array $context, ?User $actor = null): void
    {
        TeacherSecurityEvent::query()->create([
            'teacher_record_id' => $record->id,
            'actor_user_id' => $actor?->id,
            'event_type' => $event,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 1024, ''),
            'context' => $context,
            'created_at' => now(),
        ]);
    }
}
