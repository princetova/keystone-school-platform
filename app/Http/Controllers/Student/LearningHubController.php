<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\LearningLibraryService;
use App\Services\StudentAcademicWorkspaceService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class LearningHubController extends Controller
{
    public function __invoke(Request $request, LearningLibraryService $library, StudentAcademicWorkspaceService $academics): Response
    {
        $student = $library->student($request->user());
        $context = $academics->resolve($request->user());

        return Inertia::render('student/LearningHub', [
            'student' => $academics->identity($context['record']),
            'academic_context' => $academics->academicContext($context['enrollment']),
            'bookshelf' => $library->bookshelf($student)->map(fn ($book): array => ['title' => $book->title, 'slug' => $book->slug])->values(),
            'history' => $library->history($student)->map(fn ($progress): array => [
                'title' => $progress->book->title, 'slug' => $progress->book->slug,
                'progress_percent' => (float) $progress->progress_percent,
            ])->values(),
        ]);
    }
}
