<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ExaminationResultVersion;
use App\Services\StudentAcademicWorkspaceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

final class StudentResultController extends Controller
{
    public function index(Request $request, StudentAcademicWorkspaceService $workspace): Response
    {
        $context = $workspace->resolve($request->user());
        $results = ExaminationResultVersion::query()
            ->with(['schedule.academicOffering.subject:id,name', 'schedule.academicOffering.academicSession:id,name', 'schedule.academicOffering.schoolGrade:id,name'])
            ->where('student_record_id', $context['record']->id)
            ->where('status', ExaminationResultVersion::STATUS_PUBLISHED)
            ->latest('published_at')
            ->get()
            ->filter(fn (ExaminationResultVersion $result): bool => Gate::forUser($request->user())->allows('viewStudent', $result))
            ->map(fn (ExaminationResultVersion $result): array => [
                'id' => $result->id,
                'title' => $result->snapshotData()['metadata']['title'] ?? 'Examination result',
                'subject' => $result->schedule->academicOffering->subject->name,
                'session' => $result->schedule->academicOffering->academicSession->name,
                'grade' => $result->schedule->academicOffering->schoolGrade->name,
                'published_at' => $result->publishedDate()?->timezone('Africa/Lagos')->toIso8601String(),
                'objective' => $result->snapshotData()['sections']['objective'] ?? null,
                'theory' => $result->snapshotData()['sections']['theory'] ?? null,
                'total_obtained' => $result->total_obtained,
                'total_maximum' => $result->total_maximum,
                'percentage' => $result->percentage,
            ])->values();

        return Inertia::render('student/Results', [
            'student' => $workspace->identity($context['record']),
            'results' => $results,
            'status' => $request->session()->get('status'),
        ]);
    }
}
