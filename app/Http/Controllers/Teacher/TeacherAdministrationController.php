<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\StoreTeacherInvitationRequest;
use App\Models\AcademicOffering;
use App\Models\TeacherActivationCredential;
use App\Models\TeacherRecord;
use App\Models\TeacherSecurityEvent;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Notifications\TeacherActivationInvitation;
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

final class TeacherAdministrationController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('access-teacher-administration');

        $teachers = TeacherRecord::query()
            ->latest()
            ->limit(200)
            ->get()
            ->map(fn (TeacherRecord $teacher): array => [
                'id' => $teacher->id,
                'name' => trim($teacher->first_name.' '.$teacher->last_name),
                'email' => $teacher->email,
                'state' => match (true) {
                    $teacher->deactivated_at !== null => 'deactivated',
                    $teacher->activated_at !== null && $teacher->user_id !== null => 'active',
                    default => 'invited',
                },
                'activated_at' => $teacher->activated_at?->toIso8601String(),
            ]);

        $offerings = AcademicOffering::query()
            ->with(['academicSession:id,name,current_marker', 'schoolGrade:id,name,code', 'subject:id,name,code'])
            ->latest()
            ->limit(300)
            ->get()
            ->map(fn (AcademicOffering $offering): array => [
                'id' => $offering->id,
                'session_name' => $offering->academicSession->name,
                'is_current_session' => $offering->academicSession->current_marker === 1,
                'grade_name' => $offering->schoolGrade->name,
                'subject_name' => $offering->subject->name,
                'subject_code' => $offering->subject->code,
            ]);

        $assignments = TeachingAssignment::query()
            ->with([
                'teacherRecord:id,first_name,last_name,email',
                'academicOffering.academicSession:id,name,current_marker',
                'academicOffering.schoolGrade:id,name,code',
                'academicOffering.subject:id,name,code',
            ])
            ->latest()
            ->limit(400)
            ->get()
            ->map(fn (TeachingAssignment $assignment): array => [
                'id' => $assignment->id,
                'teacher_record_id' => $assignment->teacher_record_id,
                'teacher_name' => trim($assignment->teacherRecord->first_name.' '.$assignment->teacherRecord->last_name),
                'teacher_email' => $assignment->teacherRecord->email,
                'academic_offering_id' => $assignment->academic_offering_id,
                'session_name' => $assignment->academicOffering->academicSession->name,
                'grade_name' => $assignment->academicOffering->schoolGrade->name,
                'subject_name' => $assignment->academicOffering->subject->name,
                'status' => $assignment->status,
                'is_current_record' => $assignment->current_marker === 1,
                'is_current_session' => $assignment->academicOffering->academicSession->current_marker === 1,
                'assigned_at' => $assignment->assigned_at->toIso8601String(),
                'revoked_at' => $assignment->revoked_at?->toIso8601String(),
                'reason' => $assignment->reason,
            ]);

        return Inertia::render('staff/TeacherAdministration', [
            'status' => $request->session()->get('status'),
            'permissions' => [
                'can_provision' => $request->user()->can('provision-teacher-accounts'),
                'can_manage_assignments' => $request->user()->can('manage-teaching-assignments'),
            ],
            'activation_ttl_minutes' => (int) config('keystone.teacher_activation.ttl_minutes'),
            'teachers' => $teachers,
            'offerings' => $offerings,
            'assignments' => $assignments,
        ]);
    }

    public function store(StoreTeacherInvitationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $firstName = $this->normaliseName($validated['first_name']);
        $lastName = $this->normaliseName($validated['last_name']);
        $email = Str::lower(trim($validated['teacher_email']));
        /** @var User $issuer */
        $issuer = $request->user();
        $ttlMinutes = (int) config('keystone.teacher_activation.ttl_minutes');
        $token = Str::random(64);

        /** @var array{record: TeacherRecord, credential: TeacherActivationCredential} $issued */
        $issued = DB::transaction(function () use (
            $firstName,
            $lastName,
            $email,
            $issuer,
            $ttlMinutes,
            $token,
            $request,
        ): array {
            $record = TeacherRecord::query()->where('email', $email)->lockForUpdate()->first();

            if ($record === null) {
                if (User::query()->where('email', $email)->exists()) {
                    throw ValidationException::withMessages([
                        'teacher_email' => 'This email is already linked to an account. Existing-account teacher linking requires an approved workflow.',
                    ]);
                }

                $record = TeacherRecord::query()->create([
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'verified_by_user_id' => $issuer->id,
                    'verified_at' => now(),
                ]);
            } else {
                if ($record->user_id !== null || $record->activated_at !== null || $record->deactivated_at !== null) {
                    throw ValidationException::withMessages([
                        'teacher_email' => 'This teacher record cannot receive another activation invitation.',
                    ]);
                }

                if (! $this->namesMatch($record->first_name, $firstName) || ! $this->namesMatch($record->last_name, $lastName)) {
                    throw ValidationException::withMessages([
                        'teacher_email' => 'The school-authorized teacher record details do not match. No record was changed.',
                    ]);
                }
            }

            $reissued = TeacherActivationCredential::query()
                ->where('teacher_record_id', $record->id)
                ->whereNull('used_at')
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]) > 0;

            $credential = TeacherActivationCredential::query()->create([
                'teacher_record_id' => $record->id,
                'token_hash' => hash('sha256', $token),
                'expires_at' => now()->addMinutes($ttlMinutes),
                'issued_by_user_id' => $issuer->id,
            ]);

            TeacherSecurityEvent::query()->create([
                'teacher_record_id' => $record->id,
                'actor_user_id' => $issuer->id,
                'event_type' => $reissued ? 'activation_invitation_reissued' : 'activation_invitation_issued',
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 1024, ''),
                'context' => ['credential_id' => $credential->id, 'expires_at' => $credential->expires_at->toIso8601String()],
                'created_at' => now(),
            ]);

            return ['record' => $record, 'credential' => $credential];
        }, attempts: 5);

        try {
            Notification::route('mail', $issued['record']->email)
                ->notify(new TeacherActivationInvitation($issued['record'], $token, $issued['credential']->expires_at));
        } catch (Throwable $exception) {
            report($exception);
            $issued['credential']->forceFill(['revoked_at' => now()])->save();
            TeacherSecurityEvent::query()->create([
                'teacher_record_id' => $issued['record']->id,
                'actor_user_id' => $issuer->id,
                'event_type' => 'activation_invitation_delivery_failed',
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 1024, ''),
                'context' => ['credential_id' => $issued['credential']->id],
                'created_at' => now(),
            ]);

            throw ValidationException::withMessages([
                'teacher_email' => 'The activation invitation could not be delivered. No usable credential remains.',
            ]);
        }

        return to_route('staff.teachers.index')->with('status', 'The one-time teacher activation invitation was sent.');
    }

    private function normaliseName(string $value): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $value));
    }

    private function namesMatch(string $stored, string $submitted): bool
    {
        return hash_equals(mb_strtolower($this->normaliseName($stored)), mb_strtolower($this->normaliseName($submitted)));
    }
}
