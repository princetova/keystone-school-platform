<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AcademicOffering;
use App\Models\Announcement;
use App\Models\AnnouncementEvent;
use App\Models\SchoolGrade;
use App\Models\StudentRecord;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Services\AnnouncementService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

final class AnnouncementController extends Controller
{
    public function adminIndex(Request $request, AnnouncementService $service): Response
    {
        Gate::authorize('access-announcement-management');
        $items = Announcement::query()->with('author:id,name')->latest('updated_at')->paginate(20)->through(fn (Announcement $announcement): array => $service->payload($announcement));

        return Inertia::render('admin/Announcements', ['announcements' => $items, 'scope' => 'admin', 'status' => $request->session()->get('status')]);
    }

    public function staffIndex(Request $request, AnnouncementService $service): Response
    {
        Gate::authorize('access-announcement-management');
        $items = Announcement::query()->with('author:id,name')->where('author_user_id', $request->user()->id)->latest('updated_at')->paginate(20)->through(fn (Announcement $announcement): array => $service->payload($announcement));

        return Inertia::render('admin/Announcements', ['announcements' => $items, 'scope' => 'staff', 'status' => $request->session()->get('status')]);
    }

    public function create(): Response
    {
        Gate::authorize('access-announcement-management');

        return Inertia::render('admin/AnnouncementEditor', ['announcement' => null, 'options' => $this->options(auth()->user())]);
    }

    public function store(Request $request, AnnouncementService $service): RedirectResponse
    {
        Gate::authorize('access-announcement-management');
        $announcement = $service->create($request->user(), $this->validated($request));

        return to_route('admin.announcements.edit', $announcement)->with('status', 'Announcement draft created.');
    }

    public function edit(Announcement $announcement, AnnouncementService $service): Response
    {
        Gate::authorize('access-announcement-management');

        return Inertia::render('admin/AnnouncementEditor', ['announcement' => $service->payload($announcement), 'options' => $this->options(auth()->user()), 'events' => $announcement->events()->with('actor:id,name')->limit(30)->get()->map(fn (AnnouncementEvent $event): array => ['action' => $event->action, 'from_state' => $event->from_state, 'to_state' => $event->to_state, 'actor' => $event->actor?->name, 'created_at' => $event->created_at->toIso8601String()])]);
    }

    public function update(Request $request, Announcement $announcement, AnnouncementService $service): RedirectResponse
    {
        Gate::authorize('access-announcement-management');
        $service->update($request->user(), $announcement, $this->validated($request));

        return back()->with('status', 'Announcement changes saved.');
    }

    public function transition(Request $request, Announcement $announcement, string $state, AnnouncementService $service): RedirectResponse
    {
        Gate::authorize('access-announcement-management');
        $service->transition($request->user(), $announcement, $state, $request->string('feedback')->trim()->toString() ?: null);

        return back()->with('status', 'Announcement workflow updated.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'body' => ['required', 'string', 'min:10', 'max:50000'],
            'category' => ['required', 'string', 'max:80'],
            'priority' => ['required', Rule::in(['normal', 'important', 'urgent'])],
            'audience_type' => ['required', Rule::in([Announcement::AUDIENCE_ALL, Announcement::AUDIENCE_STUDENTS, Announcement::AUDIENCE_PARENTS, Announcement::AUDIENCE_STAFF, Announcement::AUDIENCE_GRADE, Announcement::AUDIENCE_OFFERING, Announcement::AUDIENCE_STUDENT])],
            'audience_id' => ['nullable', 'integer'],
            'academic_session_id' => ['nullable', 'exists:academic_sessions,id'],
            'school_term_id' => ['nullable', 'exists:school_terms,id'],
            'publish_at' => ['nullable', 'date_format:Y-m-d\\TH:i'],
            'expires_at' => ['nullable', 'date_format:Y-m-d\\TH:i', 'after:publish_at'],
            'related_route' => ['nullable', Rule::in(['student.timetable', 'staff.timetable', 'student.lessons', 'student.assignments', 'student.examinations', 'parent.portal', 'admin.timetables'])],
        ]);
        $type = (string) $data['audience_type'];
        if (in_array($type, [Announcement::AUDIENCE_GRADE, Announcement::AUDIENCE_OFFERING, Announcement::AUDIENCE_STUDENT], true) && empty($data['audience_id'])) {
            abort(422, 'This audience requires a selected academic record.');
        }
        if ($type === Announcement::AUDIENCE_GRADE) {
            abort_unless(SchoolGrade::query()->whereKey($data['audience_id'])->exists(), 422);
        }
        if ($type === Announcement::AUDIENCE_OFFERING) {
            abort_unless(AcademicOffering::query()->whereKey($data['audience_id'])->exists(), 422);
        }
        if ($type === Announcement::AUDIENCE_STUDENT) {
            abort_unless(StudentRecord::query()->whereKey($data['audience_id'])->exists(), 422);
        }
        foreach (['publish_at', 'expires_at'] as $field) {
            $data[$field] = empty($data[$field]) ? null : CarbonImmutable::createFromFormat('Y-m-d\\TH:i', (string) $data[$field], 'Africa/Lagos')->utc();
        }

        return $data;
    }

    /** @return array<string, mixed> */
    private function options(User $user): array
    {
        $options = [
            'audiences' => [
                ['value' => Announcement::AUDIENCE_ALL, 'label' => 'All eligible school users'],
                ['value' => Announcement::AUDIENCE_STUDENTS, 'label' => 'Students'],
                ['value' => Announcement::AUDIENCE_PARENTS, 'label' => 'Verified parents and guardians'],
                ['value' => Announcement::AUDIENCE_STAFF, 'label' => 'Authorized staff'],
            ],
            'categories' => ['General School Information', 'Academic Updates', 'Examination Notices', 'Parent Information', 'Staff Information', 'Events', 'Administrative Notices'],
            'grades' => SchoolGrade::query()->where('is_active', true)->orderBy('sort_order')->get(['id', 'name']),
            'offerings' => AcademicOffering::query()->with(['schoolGrade:id,name', 'subject:id,name'])->when($user->can_author_class_announcements && ! $user->can_manage_announcements, function ($query) use ($user): void {
                $teacher = TeacherRecord::query()->where('user_id', $user->id)->first();
                $query->whereIn('id', $teacher === null ? [] : TeachingAssignment::query()->where('teacher_record_id', $teacher->id)->where('status', TeachingAssignment::STATUS_ASSIGNED)->where('current_marker', 1)->pluck('academic_offering_id'));
            })->latest('id')->limit(100)->get(['id', 'school_grade_id', 'subject_id'])->map(fn (AcademicOffering $offering): array => ['id' => $offering->id, 'label' => $offering->schoolGrade->name.' · '.$offering->subject->name]),
            'can_manage' => $user->can_manage_announcements,
        ];
        if ($user->can_author_class_announcements && ! $user->can_manage_announcements) {
            $options['audiences'] = [['value' => Announcement::AUDIENCE_OFFERING, 'label' => 'My assigned offering']];
        }

        return $options;
    }
}
