<?php

namespace App\Http\Controllers\Academics;

use App\Http\Controllers\Controller;
use App\Http\Requests\Academics\CorrectStudentEnrollmentRequest;
use App\Http\Requests\Academics\StoreAcademicOfferingRequest;
use App\Http\Requests\Academics\StoreAcademicSessionRequest;
use App\Http\Requests\Academics\StoreSchoolGradeRequest;
use App\Http\Requests\Academics\StoreStudentEnrollmentRequest;
use App\Http\Requests\Academics\StoreSubjectRequest;
use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\User;
use App\Services\AcademicEnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

final class AcademicManagementController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('manage-academic-enrollment');

        $sessions = AcademicSession::query()
            ->orderByDesc('current_marker')
            ->orderByDesc('starts_on')
            ->orderByDesc('id')
            ->get()
            ->map(fn (AcademicSession $session): array => [
                'id' => $session->id,
                'name' => $session->name,
                'starts_on' => $session->starts_on?->toDateString(),
                'ends_on' => $session->ends_on?->toDateString(),
                'is_current' => $session->current_marker === 1,
            ]);

        $grades = SchoolGrade::query()
            ->orderByRaw('sort_order is null')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (SchoolGrade $grade): array => [
                'id' => $grade->id,
                'name' => $grade->name,
                'code' => $grade->code,
                'sort_order' => $grade->sort_order,
                'is_active' => $grade->is_active,
            ]);

        $subjects = Subject::query()
            ->orderBy('name')
            ->get()
            ->map(fn (Subject $subject): array => [
                'id' => $subject->id,
                'name' => $subject->name,
                'code' => $subject->code,
                'is_active' => $subject->is_active,
            ]);

        $students = StudentRecord::query()
            ->whereNotNull('registration_number')
            ->whereNotNull('first_name')
            ->whereNotNull('last_name')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'registration_number'])
            ->map(fn (StudentRecord $student): array => [
                'id' => $student->id,
                'name' => trim($student->first_name.' '.$student->last_name),
                'registration_number' => $student->registration_number,
            ]);

        $offerings = AcademicOffering::query()
            ->with(['academicSession:id,name', 'schoolGrade:id,name', 'subject:id,name,code'])
            ->latest()
            ->limit(200)
            ->get()
            ->map(fn (AcademicOffering $offering): array => [
                'id' => $offering->id,
                'academic_session_id' => $offering->academic_session_id,
                'school_grade_id' => $offering->school_grade_id,
                'subject_id' => $offering->subject_id,
                'session_name' => $offering->academicSession->name,
                'grade_name' => $offering->schoolGrade->name,
                'subject_name' => $offering->subject->name,
                'subject_code' => $offering->subject->code,
            ]);

        $enrollments = StudentEnrollment::query()
            ->with([
                'studentRecord:id,first_name,last_name,registration_number',
                'academicSession:id,name,current_marker',
                'schoolGrade:id,name,code',
            ])
            ->latest()
            ->limit(300)
            ->get()
            ->map(fn (StudentEnrollment $enrollment): array => [
                'id' => $enrollment->id,
                'student_record_id' => $enrollment->student_record_id,
                'student_name' => trim($enrollment->studentRecord->first_name.' '.$enrollment->studentRecord->last_name),
                'registration_number' => $enrollment->studentRecord->registration_number,
                'academic_session_id' => $enrollment->academic_session_id,
                'session_name' => $enrollment->academicSession->name,
                'school_grade_id' => $enrollment->school_grade_id,
                'grade_name' => $enrollment->schoolGrade->name,
                'status' => $enrollment->status,
                'is_current_record' => $enrollment->current_marker === 1,
                'is_current_session' => $enrollment->academicSession->current_marker === 1,
                'effective_on' => $enrollment->effective_on?->toDateString(),
                'ended_at' => $enrollment->ended_at?->toIso8601String(),
                'reason' => $enrollment->reason,
                'created_at' => $enrollment->created_at?->toIso8601String(),
            ]);

        return Inertia::render('staff/AcademicManagement', [
            'status' => $request->session()->get('status'),
            'sessions' => $sessions,
            'grades' => $grades,
            'subjects' => $subjects,
            'students' => $students,
            'offerings' => $offerings,
            'enrollments' => $enrollments,
        ]);
    }

    public function storeSession(StoreAcademicSessionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        /** @var User $actor */
        $actor = $request->user();

        DB::transaction(function () use ($validated, $actor): void {
            if ($validated['make_current']) {
                AcademicSession::query()->whereNotNull('current_marker')->lockForUpdate()->update([
                    'current_marker' => null,
                    'updated_by_user_id' => $actor->id,
                ]);
            }

            AcademicSession::query()->create([
                'name' => trim($validated['name']),
                'starts_on' => $validated['starts_on'] ?? null,
                'ends_on' => $validated['ends_on'] ?? null,
                'current_marker' => $validated['make_current'] ? 1 : null,
                'created_by_user_id' => $actor->id,
                'updated_by_user_id' => $actor->id,
            ]);
        }, attempts: 5);

        return to_route('staff.academics.index')->with('status', 'Academic session created.');
    }

    public function setCurrentSession(Request $request, AcademicSession $academicSession): RedirectResponse
    {
        Gate::authorize('manage-academic-enrollment');
        /** @var User $actor */
        $actor = $request->user();

        DB::transaction(function () use ($academicSession, $actor): void {
            AcademicSession::query()->whereNotNull('current_marker')->lockForUpdate()->update([
                'current_marker' => null,
                'updated_by_user_id' => $actor->id,
            ]);

            AcademicSession::query()->whereKey($academicSession->id)->update([
                'current_marker' => 1,
                'updated_by_user_id' => $actor->id,
            ]);
        }, attempts: 5);

        return to_route('staff.academics.index')->with('status', $academicSession->name.' is now the current academic session.');
    }

    public function storeGrade(StoreSchoolGradeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        /** @var User $actor */
        $actor = $request->user();

        SchoolGrade::query()->create([
            'name' => trim($validated['name']),
            'code' => filled($validated['code'] ?? null) ? Str::upper(trim($validated['code'])) : null,
            'sort_order' => $validated['sort_order'] ?? null,
            'is_active' => true,
            'created_by_user_id' => $actor->id,
        ]);

        return to_route('staff.academics.index')->with('status', 'School grade created.');
    }

    public function storeSubject(StoreSubjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        /** @var User $actor */
        $actor = $request->user();

        Subject::query()->create([
            'name' => trim($validated['name']),
            'code' => filled($validated['code'] ?? null) ? Str::upper(trim($validated['code'])) : null,
            'is_active' => true,
            'created_by_user_id' => $actor->id,
        ]);

        return to_route('staff.academics.index')->with('status', 'Subject created.');
    }

    public function storeOffering(StoreAcademicOfferingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        /** @var User $actor */
        $actor = $request->user();

        AcademicOffering::query()->firstOrCreate(
            [
                'academic_session_id' => $validated['academic_session_id'],
                'school_grade_id' => $validated['school_grade_id'],
                'subject_id' => $validated['subject_id'],
            ],
            ['created_by_user_id' => $actor->id],
        );

        return to_route('staff.academics.index')->with('status', 'Subject offering assigned.');
    }

    public function storeEnrollment(
        StoreStudentEnrollmentRequest $request,
        AcademicEnrollmentService $enrollments,
    ): RedirectResponse {
        $validated = $request->validated();
        /** @var User $actor */
        $actor = $request->user();

        $enrollments->enroll(
            StudentRecord::query()->whereKey($validated['student_record_id'])->firstOrFail(),
            AcademicSession::query()->whereKey($validated['academic_session_id'])->firstOrFail(),
            SchoolGrade::query()->whereKey($validated['school_grade_id'])->firstOrFail(),
            $actor,
            $validated['effective_on'] ?? null,
            filled($validated['reason'] ?? null) ? trim($validated['reason']) : null,
        );

        return to_route('staff.academics.index')->with('status', 'Verified student enrollment recorded.');
    }

    public function correctEnrollment(
        CorrectStudentEnrollmentRequest $request,
        StudentEnrollment $studentEnrollment,
        AcademicEnrollmentService $enrollments,
    ): RedirectResponse {
        $validated = $request->validated();
        /** @var User $actor */
        $actor = $request->user();

        $enrollments->correct(
            $studentEnrollment,
            SchoolGrade::query()->whereKey($validated['school_grade_id'])->firstOrFail(),
            $actor,
            trim($validated['reason']),
        );

        return to_route('staff.academics.index')->with('status', 'Enrollment correction recorded without deleting history.');
    }
}
