<?php

namespace App\Http\Controllers\Student;

use App\Exceptions\RegistrationSequenceExhausted;
use App\Http\Controllers\Controller;
use App\Models\StudentActivationCredential;
use App\Models\StudentRecord;
use App\Models\StudentSecurityEvent;
use App\Models\User;
use App\Notifications\StudentActivationInvitation;
use App\Support\StudentRegistrationNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

final class StudentActivationAdministrationController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('create', StudentRecord::class);

        $records = StudentRecord::query()
            ->where('verified_by_user_id', $request->user()->id)
            ->whereNotNull('registration_number')
            ->latest()
            ->limit(8)
            ->get(['registration_number', 'first_name', 'last_name', 'email', 'activated_at', 'created_at'])
            ->map(fn (StudentRecord $record): array => [
                'registration_number' => $record->registration_number,
                'name' => trim($record->first_name.' '.$record->last_name),
                'email' => $record->email,
                'state' => $record->activated_at === null ? 'invited' : 'activated',
                'created_at' => $record->created_at?->toIso8601String(),
            ]);

        return Inertia::render('student/ActivationDesk', [
            'status' => $request->session()->get('status'),
            'activationTtlMinutes' => (int) config('keystone.student_activation.ttl_minutes'),
            'recentRecords' => $records,
        ]);
    }

    public function store(Request $request, StudentRegistrationNumber $registrationNumbers): RedirectResponse
    {
        Gate::authorize('create', StudentRecord::class);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'min:1', 'max:60'],
            'last_name' => ['required', 'string', 'min:1', 'max:60'],
            'admission_section' => ['required', Rule::in([StudentRegistrationNumber::JUNIOR, StudentRegistrationNumber::SENIOR])],
            'admission_year' => ['required', 'integer', 'between:2000,2099'],
            'parent_registered_phone' => ['required', 'string', 'regex:/\A0[0-9]{10}\z/'],
            'student_email' => ['required', 'email:rfc', 'max:254'],
        ], [
            'parent_registered_phone.regex' => 'The parent phone number must be exactly 11 numerical digits in Nigerian local format.',
        ]);

        $firstName = $this->normaliseName($validated['first_name']);
        $lastName = $this->normaliseName($validated['last_name']);
        $admissionSection = $validated['admission_section'];
        $admissionYear = (int) $validated['admission_year'];
        $parentPhone = $validated['parent_registered_phone'];
        $email = Str::lower(trim($validated['student_email']));
        $issuer = $request->user();
        $ttlMinutes = (int) config('keystone.student_activation.ttl_minutes');
        $token = Str::random(64);

        try {
            /** @var array{record: StudentRecord, credential: StudentActivationCredential} $issued */
            $issued = DB::transaction(function () use (
                $registrationNumbers,
                $firstName,
                $lastName,
                $admissionSection,
                $admissionYear,
                $parentPhone,
                $email,
                $issuer,
                $ttlMinutes,
                $token,
            ): array {
                $record = StudentRecord::query()->where('email', $email)->lockForUpdate()->first();

                if ($record === null) {
                    if (User::query()->where('email', $email)->exists()) {
                        throw ValidationException::withMessages([
                            'student_email' => 'This email is already linked to an account.',
                        ]);
                    }

                    $allocation = $registrationNumbers->allocate($admissionSection, $admissionYear);
                    $name = $firstName.' '.$lastName;
                    $record = StudentRecord::create([
                        // Keep the original Phase 03A reference populated for backwards compatibility.
                        'student_reference' => $allocation['registration_number'],
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'registration_number' => $allocation['registration_number'],
                        'admission_section' => $admissionSection,
                        'admission_year' => $admissionYear,
                        'registration_sequence' => $allocation['sequence'],
                        'parent_registered_phone' => $parentPhone,
                        'name' => $name,
                        'email' => $email,
                        'verified_at' => now(),
                        'verified_by_user_id' => $issuer->id,
                    ]);
                } else {
                    if ($record->user_id !== null || $record->activated_at !== null) {
                        throw ValidationException::withMessages([
                            'student_email' => 'This student record already has an activated account.',
                        ]);
                    }

                    $detailsMatch = $record->registration_number !== null
                        && $this->namesMatch($record->first_name, $firstName)
                        && $this->namesMatch($record->last_name, $lastName)
                        && $record->admission_section === $admissionSection
                        && $record->admission_year === $admissionYear
                        && hash_equals((string) $record->parent_registered_phone, $parentPhone);

                    if (! $detailsMatch) {
                        throw ValidationException::withMessages([
                            'student_email' => 'The verified student record details do not match. No record was changed.',
                        ]);
                    }
                }

                $reissued = StudentActivationCredential::query()
                    ->where('student_record_id', $record->id)
                    ->whereNull('used_at')
                    ->whereNull('revoked_at')
                    ->update(['revoked_at' => now()]) > 0;

                $credential = StudentActivationCredential::create([
                    'student_record_id' => $record->id,
                    'token_hash' => hash('sha256', $token),
                    'expires_at' => now()->addMinutes($ttlMinutes),
                    'issued_by_user_id' => $issuer->id,
                ]);

                StudentSecurityEvent::create([
                    'student_record_id' => $record->id,
                    'actor_user_id' => $issuer->id,
                    'event_type' => $reissued ? 'activation_invitation_reissued' : 'activation_invitation_issued',
                    'ip_address' => request()->ip(),
                    'user_agent' => Str::limit((string) request()->userAgent(), 1024, ''),
                    'context' => ['credential_id' => $credential->id, 'expires_at' => $credential->expires_at->toIso8601String()],
                ]);

                return ['record' => $record, 'credential' => $credential];
            }, attempts: 5);
        } catch (RegistrationSequenceExhausted) {
            throw ValidationException::withMessages([
                'admission_year' => 'No registration numbers remain for this section and admission year.',
            ]);
        }

        try {
            Notification::route('mail', $issued['record']->email)
                ->notify(new StudentActivationInvitation($issued['record'], $token, $issued['credential']->expires_at));
        } catch (Throwable $exception) {
            report($exception);
            $issued['credential']->forceFill(['revoked_at' => now()])->save();
            StudentSecurityEvent::create([
                'student_record_id' => $issued['record']->id,
                'actor_user_id' => $issuer->id,
                'event_type' => 'activation_invitation_delivery_failed',
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 1024, ''),
                'context' => ['credential_id' => $issued['credential']->id],
            ]);

            throw ValidationException::withMessages([
                'student_email' => 'The activation invitation could not be delivered. No usable credential remains.',
            ]);
        }

        return redirect()->route('staff.student-activations.index')->with(
            'status',
            'Registration number '.$issued['record']->registration_number.' was issued and its one-time activation invitation was sent.',
        );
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
}
