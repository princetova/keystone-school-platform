<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\StudentAcademicWorkspaceService;
use App\Services\TimetableService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class StudentTimetableController extends Controller
{
    public function __invoke(Request $request, StudentAcademicWorkspaceService $workspace, TimetableService $service): Response
    {
        $context = $workspace->resolve($request->user());

        return Inertia::render('student/Timetable', ['student' => $workspace->identity($context['record']), 'academic_context' => $workspace->academicContext($context['enrollment']), 'entries' => $service->forStudent($context['record'])]);
    }
}
