<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicOffering;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

final class StudentWorkspaceController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $record = StudentRecord::query()
            ->select([
                'id',
                'user_id',
                'first_name',
                'last_name',
                'registration_number',
                'admission_section',
                'admission_year',
            ])
            ->where('user_id', $request->user()->id)
            ->first();

        if (
            $record === null
            || $record->first_name === null
            || $record->last_name === null
            || $record->registration_number === null
            || $record->admission_section === null
            || $record->admission_year === null
        ) {
            abort(403, 'This workspace requires an activated student account.');
        }

        Gate::authorize('view', $record);

        $currentEnrollment = StudentEnrollment::query()
            ->with(['academicSession:id,name', 'schoolGrade:id,name,code'])
            ->where('student_record_id', $record->id)
            ->where('current_marker', 1)
            ->whereHas('academicSession', fn ($query) => $query->where('current_marker', 1))
            ->first();

        $subjects = $currentEnrollment === null
            ? collect()
            : AcademicOffering::query()
                ->with('subject:id,name,code,is_active')
                ->where('academic_session_id', $currentEnrollment->academic_session_id)
                ->where('school_grade_id', $currentEnrollment->school_grade_id)
                ->whereHas('subject', fn ($query) => $query->where('is_active', true))
                ->get()
                ->sortBy(fn (AcademicOffering $offering): string => $offering->subject->name)
                ->values()
                ->map(fn (AcademicOffering $offering): array => [
                    'id' => $offering->subject->id,
                    'name' => $offering->subject->name,
                    'code' => $offering->subject->code,
                ]);

        return Inertia::render('student/Dashboard', [
            'student' => [
                'first_name' => $record->first_name,
                'last_name' => $record->last_name,
                'full_name' => trim($record->first_name.' '.$record->last_name),
                'registration_number' => $record->registration_number,
                'admission_section' => $record->admission_section,
                'admission_year' => $record->admission_year,
            ],
            'academic_context' => [
                'grade' => [
                    'status' => $currentEnrollment === null ? 'not_assigned' : 'verified',
                    'label' => $currentEnrollment?->schoolGrade->name,
                ],
                'session' => [
                    'status' => $currentEnrollment === null ? 'not_available' : 'verified',
                    'label' => $currentEnrollment?->academicSession->name,
                ],
            ],
            'academic_overview' => [
                'subjects' => [
                    'status' => $subjects->isEmpty() ? 'not_connected' : 'available',
                    'count' => $subjects->isEmpty() ? null : $subjects->count(),
                ],
                'assignments' => [
                    'status' => 'not_connected',
                    'count' => null,
                ],
                'activities' => [
                    'status' => 'not_connected',
                    'count' => null,
                ],
            ],
            'subjects' => $subjects,
            'status' => $request->session()->get('status'),
        ]);
    }
}
