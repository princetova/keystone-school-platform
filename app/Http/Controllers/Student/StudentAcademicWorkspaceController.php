<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicOffering;
use App\Services\StudentAcademicWorkspaceService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class StudentAcademicWorkspaceController extends Controller
{
    public function index(Request $request, StudentAcademicWorkspaceService $workspace): Response
    {
        $context = $workspace->resolve($request->user());
        $offerings = $workspace->offerings($context['enrollment']);

        return Inertia::render('student/Academics', [
            'student' => $workspace->identity($context['record']),
            'academic_context' => $workspace->academicContext($context['enrollment']),
            'subjects' => $workspace->subjectSummaries($offerings),
            'enrollment_history' => $workspace->enrollmentHistory($context['record']),
            'availability' => [
                'timetable' => 'not_available',
                'learning_materials' => 'not_available',
            ],
        ]);
    }

    public function subject(
        Request $request,
        AcademicOffering $offering,
        StudentAcademicWorkspaceService $workspace,
    ): Response {
        $context = $workspace->resolve($request->user());
        $enrollment = $context['enrollment'];

        abort_if(
            $enrollment === null
            || $offering->academic_session_id !== $enrollment->academic_session_id
            || $offering->school_grade_id !== $enrollment->school_grade_id,
            403,
            'This subject is not part of your verified academic enrollment.',
        );

        $authorizedOffering = $workspace->offerings($enrollment)->firstWhere('id', $offering->id);
        abort_if($authorizedOffering === null, 403, 'This subject is not available in your verified academic enrollment.');

        $subject = $workspace->subjectSummaries(new Collection([$authorizedOffering]))->first();

        return Inertia::render('student/Subject', [
            'student' => $workspace->identity($context['record']),
            'academic_context' => $workspace->academicContext($enrollment),
            'subject' => $subject,
            'resources' => [
                'status' => 'not_available',
                'items' => [],
            ],
        ]);
    }

    public function assignments(Request $request, StudentAcademicWorkspaceService $workspace): Response
    {
        $context = $workspace->resolve($request->user());

        return Inertia::render('student/Assignments', [
            'student' => $workspace->identity($context['record']),
            'academic_context' => $workspace->academicContext($context['enrollment']),
            'assignments' => [
                'status' => 'not_available',
                'items' => [],
            ],
        ]);
    }
}
