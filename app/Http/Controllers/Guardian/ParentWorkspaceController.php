<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Models\AcademicOffering;
use App\Models\ExaminationResultVersion;
use App\Models\GuardianRecord;
use App\Models\StudentEnrollment;
use App\Models\WebsiteContent;
use App\Services\AnnouncementService;
use App\Services\TimetableService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

final class ParentWorkspaceController extends Controller
{
    public function __invoke(Request $request, TimetableService $timetables, AnnouncementService $announcements): Response
    {
        $guardian = GuardianRecord::query()
            ->where('user_id', $request->user()->id)
            ->whereNotNull('verified_at')
            ->whereNotNull('activated_at')
            ->first();

        abort_if($guardian === null, 403, 'This workspace requires an activated parent or guardian account.');
        Gate::authorize('view', $guardian);

        $links = $guardian->studentLinks()
            ->whereNull('revoked_at')
            ->with('studentRecord:id,first_name,last_name,registration_number,admission_section,admission_year')
            ->orderBy('id')
            ->get();

        abort_if($links->isEmpty(), 403, 'No active student relationship is authorized for this account.');

        $requestedStudentId = $request->integer('child') ?: null;
        $selectedLink = $requestedStudentId === null
            ? $links->first()
            : $links->firstWhere('student_record_id', $requestedStudentId);
        abort_if($selectedLink === null, 403, 'That student is not authorized for this parent account.');

        $student = $selectedLink->studentRecord;
        Gate::authorize('viewAsGuardian', $student);

        $studentIds = $links->pluck('student_record_id')->all();
        $enrollments = StudentEnrollment::query()
            ->with(['academicSession:id,name', 'schoolGrade:id,name,code'])
            ->whereIn('student_record_id', $studentIds)
            ->where('current_marker', 1)
            ->whereHas('academicSession', fn ($query) => $query->where('current_marker', 1))
            ->get()
            ->keyBy('student_record_id');
        $currentEnrollment = $enrollments->get($student->id);

        $releasedResults = ExaminationResultVersion::query()
            ->with(['schedule.academicOffering.subject:id,name', 'schedule.academicOffering.academicSession:id,name', 'schedule.academicOffering.schoolGrade:id,name'])
            ->where('student_record_id', $student->id)
            ->where('status', ExaminationResultVersion::STATUS_PUBLISHED)
            ->latest('published_at')
            ->get()
            ->filter(fn (ExaminationResultVersion $result): bool => Gate::forUser($request->user())->allows('viewGuardian', $result))
            ->map(fn (ExaminationResultVersion $result): array => [
                'id' => $result->id,
                'title' => $result->snapshotData()['metadata']['title'] ?? 'Examination result',
                'subject' => $result->schedule->academicOffering->subject->name,
                'session' => $result->schedule->academicOffering->academicSession->name,
                'published_at' => $result->publishedDate()?->timezone('Africa/Lagos')->toIso8601String(),
                'total_obtained' => $result->total_obtained,
                'total_maximum' => $result->total_maximum,
                'percentage' => $result->percentage,
            ])->values();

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

        return Inertia::render('parent/Dashboard', [
            'guardian' => [
                'first_name' => $guardian->first_name,
                'last_name' => $guardian->last_name,
                'full_name' => trim($guardian->first_name.' '.$guardian->last_name),
            ],
            'children' => $links->map(function ($link) use ($enrollments): array {
                $record = $link->studentRecord;
                $enrollment = $enrollments->get($record->id);

                return [
                    'id' => $record->id,
                    'full_name' => trim($record->first_name.' '.$record->last_name),
                    'registration_number' => $record->registration_number,
                    'grade' => $enrollment?->schoolGrade->name,
                    'selected' => false,
                ];
            })->map(fn (array $child): array => [
                ...$child,
                'selected' => $child['id'] === $student->id,
            ])->values(),
            'student' => [
                'id' => $student->id,
                'first_name' => $student->first_name,
                'last_name' => $student->last_name,
                'full_name' => trim($student->first_name.' '.$student->last_name),
                'registration_number' => $student->registration_number,
                'admission_section' => $student->admission_section,
                'admission_year' => $student->admission_year,
            ],
            'academic_context' => [
                'grade' => $currentEnrollment?->schoolGrade->name,
                'session' => $currentEnrollment?->academicSession->name,
                'status' => $currentEnrollment === null ? 'not_available' : 'verified',
            ],
            'subjects' => $subjects,
            'attendance' => ['status' => 'not_available', 'message' => 'Student attendance records are not connected yet.'],
            'results' => $releasedResults->isEmpty()
                ? ['status' => 'not_available', 'message' => 'No released academic results are available in this portal yet.', 'items' => []]
                : ['status' => 'available', 'message' => null, 'items' => $releasedResults],
            'notifications' => ['status' => 'available', 'count' => $announcements->unreadCount($request->user())],
            'announcements' => $this->announcements(),
            'calendar' => $this->calendar(),
            'timetable' => $timetables->forStudent($student),
            'status' => $request->session()->get('status'),
        ]);
    }

    /** @return Collection<int, array{id:int,title:string,excerpt:string|null,published_at:string|null,url:string}> */
    private function announcements(): Collection
    {
        return WebsiteContent::query()
            ->publiclyVisible()
            ->where('content_type', WebsiteContent::TYPE_NEWS)
            ->latest('published_at')
            ->limit(3)
            ->get()
            ->map(fn (WebsiteContent $content): array => [
                'id' => $content->id,
                'title' => $content->title,
                'excerpt' => $content->excerpt,
                'published_at' => $content->published_at?->timezone('Africa/Lagos')->toIso8601String(),
                'url' => route('news.show', $content->slug),
            ]);
    }

    /** @return Collection<int, array{id:int,title:string,starts_at:string,location:string|null,url:string}> */
    private function calendar(): Collection
    {
        return WebsiteContent::query()
            ->publiclyVisible()
            ->where('content_type', WebsiteContent::TYPE_EVENT)
            ->whereNotNull('event_starts_at')
            ->where(function ($query): void {
                $query->where('event_starts_at', '>=', now())
                    ->orWhere('event_ends_at', '>=', now());
            })
            ->orderBy('event_starts_at')
            ->limit(4)
            ->get()
            ->map(fn (WebsiteContent $content): array => [
                'id' => $content->id,
                'title' => $content->title,
                'starts_at' => $content->event_starts_at->timezone('Africa/Lagos')->toIso8601String(),
                'location' => $content->event_location,
                'url' => route('events.show', $content->slug),
            ]);
    }
}
