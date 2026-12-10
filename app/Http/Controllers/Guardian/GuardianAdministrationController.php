<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guardian\StoreGuardianInvitationRequest;
use App\Models\GuardianActivationCredential;
use App\Models\GuardianRecord;
use App\Models\GuardianSecurityEvent;
use App\Models\GuardianStudentLink;
use App\Models\StudentRecord;
use App\Models\User;
use App\Notifications\GuardianActivationInvitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

final class GuardianAdministrationController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('provision-guardian-accounts');

        $guardians = GuardianRecord::query()
            ->with([
                'studentLinks' => fn ($query) => $query
                    ->with('studentRecord:id,first_name,last_name,registration_number')
                    ->latest('authorized_at'),
            ])
            ->latest()
            ->limit(250)
            ->get()
            ->map(fn (GuardianRecord $guardian): array => [
                'id' => $guardian->id,
                'name' => trim($guardian->first_name.' '.$guardian->last_name),
                'email' => $guardian->email,
                'registered_phone' => $guardian->registered_phone,
                'state' => $guardian->user_id !== null && $guardian->activated_at !== null ? 'active' : 'invited',
                'activated_at' => $guardian->activated_at?->toIso8601String(),
                'children' => $guardian->studentLinks->map(fn (GuardianStudentLink $link): array => [
                    'link_id' => $link->id,
                    'name' => trim(($link->studentRecord->first_name ?? '').' '.($link->studentRecord->last_name ?? '')),
                    'registration_number' => $link->studentRecord->registration_number,
                    'authorized_at' => $link->authorized_at->toIso8601String(),
                    'revoked_at' => $link->revoked_at?->toIso8601String(),
                ]),
            ]);

        return Inertia::render('staff/GuardianAdministration', [
            'guardians' => $guardians,
            'activation_ttl_minutes' => (int) config('keystone.guardian_activation.ttl_minutes'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreGuardianInvitationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $firstName = $this->normaliseName($validated['first_name']);
        $lastName = $this->normaliseName($validated['last_name']);
        $email = Str::lower(trim($validated['guardian_email']));
        $phone = trim($validated['registered_phone']);
        $registrationNumber = Str::upper(trim($validated['student_registration_number']));
        $token = Str::random(64);
        $ttlMinutes = (int) config('keystone.guardian_activation.ttl_minutes');
        /** @var User $issuer */
        $issuer = $request->user();

        /** @var array{guardian: GuardianRecord, credential: GuardianActivationCredential|null, linked_existing_account: bool} $issued */
        $issued = DB::transaction(function () use (
            $request,
            $firstName,
            $lastName,
            $email,
            $phone,
            $registrationNumber,
            $token,
            $ttlMinutes,
            $issuer,
        ): array {
            $student = StudentRecord::query()
                ->where('registration_number', $registrationNumber)
                ->whereNotNull('verified_at')
                ->lockForUpdate()
                ->first();

            if ($student === null) {
                throw ValidationException::withMessages([
                    'student_registration_number' => 'No verified student record matches this registration number.',
                ]);
            }

            if ($student->parent_registered_phone === null || ! hash_equals($student->parent_registered_phone, $phone)) {
                throw ValidationException::withMessages([
                    'registered_phone' => 'The phone number does not match the school-authorized student record.',
                ]);
            }

            $guardian = GuardianRecord::query()->where('email', $email)->lockForUpdate()->first();

            if ($guardian === null) {
                if (User::query()->where('email', $email)->exists()) {
                    throw ValidationException::withMessages([
                        'guardian_email' => 'This email already belongs to another account. Existing-account guardian linking requires an approved workflow.',
                    ]);
                }

                $guardian = GuardianRecord::query()->create([
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'registered_phone' => $phone,
                    'verified_at' => now(),
                    'verified_by_user_id' => $issuer->id,
                ]);
            } elseif (
                ! $this->namesMatch($guardian->first_name, $firstName)
                || ! $this->namesMatch($guardian->last_name, $lastName)
                || ! hash_equals($guardian->registered_phone, $phone)
            ) {
                throw ValidationException::withMessages([
                    'guardian_email' => 'The school-authorized guardian details do not match. No record was changed.',
                ]);
            }

            $link = GuardianStudentLink::query()
                ->where('guardian_record_id', $guardian->id)
                ->where('student_record_id', $student->id)
                ->lockForUpdate()
                ->first();
            $linkEvent = 'student_link_confirmed';

            if ($link === null) {
                $link = GuardianStudentLink::query()->create([
                    'guardian_record_id' => $guardian->id,
                    'student_record_id' => $student->id,
                    'authorized_at' => now(),
                    'authorized_by_user_id' => $issuer->id,
                ]);
                $linkEvent = 'student_link_authorized';
            } elseif ($link->revoked_at !== null) {
                $link->forceFill([
                    'authorized_at' => now(),
                    'authorized_by_user_id' => $issuer->id,
                    'revoked_at' => null,
                ])->save();
                $linkEvent = 'student_link_reauthorized';
            }

            $this->recordEvent($request, $guardian, $linkEvent, [
                'guardian_student_link_id' => $link->id,
                'student_record_id' => $student->id,
            ], $issuer);

            if ($guardian->user_id !== null && $guardian->activated_at !== null) {
                return ['guardian' => $guardian, 'credential' => null, 'linked_existing_account' => true];
            }

            if (User::query()->where('email', $email)->exists()) {
                throw ValidationException::withMessages([
                    'guardian_email' => 'This email is no longer available for guardian activation.',
                ]);
            }

            $reissued = GuardianActivationCredential::query()
                ->where('guardian_record_id', $guardian->id)
                ->whereNull('used_at')
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]) > 0;

            $credential = GuardianActivationCredential::query()->create([
                'guardian_record_id' => $guardian->id,
                'token_hash' => hash('sha256', $token),
                'expires_at' => now()->addMinutes($ttlMinutes),
                'issued_by_user_id' => $issuer->id,
            ]);

            $this->recordEvent(
                $request,
                $guardian,
                $reissued ? 'activation_invitation_reissued' : 'activation_invitation_issued',
                ['credential_id' => $credential->id, 'expires_at' => $credential->expires_at->toIso8601String()],
                $issuer,
            );

            return ['guardian' => $guardian, 'credential' => $credential, 'linked_existing_account' => false];
        }, attempts: 5);

        if ($issued['linked_existing_account']) {
            return to_route('staff.guardians.index')->with('status', 'The child is now linked to the active parent account.');
        }

        $credential = $issued['credential'];
        if ($credential === null) {
            throw new \LogicException('A newly issued guardian invitation must have an activation credential.');
        }

        try {
            Notification::route('mail', (string) $issued['guardian']->email)
                ->notify(new GuardianActivationInvitation($issued['guardian'], $token, $credential->expires_at));
        } catch (Throwable $exception) {
            report($exception);
            $credential->forceFill(['revoked_at' => now()])->save();
            $this->recordEvent($request, $issued['guardian'], 'activation_invitation_delivery_failed', [
                'credential_id' => $credential->id,
            ], $issuer);

            throw ValidationException::withMessages([
                'guardian_email' => 'The activation invitation could not be delivered. No usable credential remains.',
            ]);
        }

        return to_route('staff.guardians.index')->with('status', 'The one-time parent activation invitation was sent.');
    }

    public function revokeLink(Request $request, GuardianStudentLink $guardianStudentLink): RedirectResponse
    {
        Gate::authorize('provision-guardian-accounts');
        $validated = $request->validate(['reason' => ['required', 'string', 'min:10', 'max:500']]);
        /** @var User $actor */
        $actor = $request->user();

        DB::transaction(function () use ($request, $guardianStudentLink, $validated, $actor): void {
            $link = GuardianStudentLink::query()->whereKey($guardianStudentLink->id)->lockForUpdate()->firstOrFail();
            if ($link->revoked_at !== null) {
                return;
            }

            $link->forceFill(['revoked_at' => now()])->save();
            $this->recordEvent($request, $link->guardianRecord, 'student_link_revoked', [
                'guardian_student_link_id' => $link->id,
                'student_record_id' => $link->student_record_id,
                'reason' => $validated['reason'],
            ], $actor);
        }, attempts: 3);

        return to_route('staff.guardians.index')->with('status', 'The guardian relationship was revoked and access ended immediately.');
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
