<?php

namespace App\Services;

use App\Models\AcademicOffering;
use App\Models\Announcement;
use App\Models\AnnouncementEvent;
use App\Models\AnnouncementRead;
use App\Models\AnnouncementVersion;
use App\Models\GuardianRecord;
use App\Models\GuardianStudentLink;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class AnnouncementService
{
    /** @param array<string, mixed> $data */
    public function create(User $actor, array $data): Announcement
    {
        $this->assertCanAuthor($actor, $data);

        return DB::transaction(function () use ($actor, $data): Announcement {
            $announcement = Announcement::query()->create($this->attributes($actor, $data, Announcement::STATE_DRAFT));
            $this->version($announcement, $actor);
            $this->event($announcement, $actor, 'created', null, Announcement::STATE_DRAFT);

            return $announcement;
        });
    }

    /** @param array<string, mixed> $data */
    public function update(User $actor, Announcement $announcement, array $data): Announcement
    {
        abort_if($announcement->state === Announcement::STATE_ARCHIVED, 422, 'Archived announcements cannot be edited.');
        abort_if(! in_array($announcement->state, [Announcement::STATE_DRAFT, Announcement::STATE_RETURNED], true), 422, 'Only draft or returned announcements can be edited.');
        $this->assertCanAuthor($actor, $data);
        abort_unless($announcement->author_user_id === $actor->id || $actor->can_manage_announcements, 403);

        return DB::transaction(function () use ($actor, $announcement, $data): Announcement {
            $announcement->update($this->attributes($actor, $data, $announcement->state));
            $this->version($announcement, $actor);
            $this->event($announcement, $actor, 'updated', $announcement->state, $announcement->state);

            return $announcement->refresh();
        });
    }

    public function transition(User $actor, Announcement $announcement, string $to, ?string $feedback = null): Announcement
    {
        return DB::transaction(function () use ($actor, $announcement, $to, $feedback): Announcement {
            $current = Announcement::query()->lockForUpdate()->findOrFail($announcement->id);
            $from = $current->state;
            $allowed = match ($to) {
                Announcement::STATE_SUBMITTED => in_array($from, [Announcement::STATE_DRAFT, Announcement::STATE_RETURNED], true),
                Announcement::STATE_UNDER_REVIEW => $from === Announcement::STATE_SUBMITTED,
                Announcement::STATE_APPROVED => $from === Announcement::STATE_UNDER_REVIEW,
                Announcement::STATE_RETURNED => $from === Announcement::STATE_UNDER_REVIEW,
                Announcement::STATE_PUBLISHED => $from === Announcement::STATE_APPROVED,
                Announcement::STATE_ARCHIVED => in_array($from, [Announcement::STATE_PUBLISHED, Announcement::STATE_SCHEDULED], true),
                default => false,
            };
            if (! $allowed) {
                throw ValidationException::withMessages(['state' => 'That announcement transition is not available.']);
            }
            if ($to === Announcement::STATE_SUBMITTED) {
                abort_unless($current->author_user_id === $actor->id || $actor->can_manage_announcements, 403);
                $current->submitted_at = now();
            }
            if (in_array($to, [Announcement::STATE_UNDER_REVIEW, Announcement::STATE_APPROVED, Announcement::STATE_RETURNED], true)) {
                abort_unless($actor->can_review_announcements || $actor->can_manage_announcements, 403);
                $current->reviewer_user_id = $actor->id;
                $current->reviewed_at = now();
                $current->review_feedback = $feedback;
            }
            if ($to === Announcement::STATE_PUBLISHED) {
                abort_unless($actor->can_publish_announcements || $actor->can_manage_announcements, 403);
                $current->publisher_user_id = $actor->id;
                $current->publish_at ??= now();
                $current->state = $current->publish_at->isFuture() ? Announcement::STATE_SCHEDULED : Announcement::STATE_PUBLISHED;
                $current->published_at = $current->state === Announcement::STATE_PUBLISHED ? now() : null;
            } else {
                $current->state = $to;
            }
            if ($to === Announcement::STATE_ARCHIVED) {
                $current->archived_at = now();
            }
            $current->save();
            $this->event($current, $actor, 'state_changed', $from, $current->state, $feedback === null ? null : ['feedback' => $feedback]);

            return $current;
        });
    }

    /** @return Collection<int, Announcement> */
    public function visibleFor(User $user): Collection
    {
        $items = Announcement::query()->timeVisible()->with(['author:id,name', 'reads' => fn ($query) => $query->where('user_id', $user->id)])->latest('publish_at')->limit(100)->get();

        return $items->filter(fn (Announcement $announcement): bool => $this->eligible($user, $announcement))->values();
    }

    public function unreadCount(User $user): int
    {
        return $this->visibleFor($user)->filter(fn (Announcement $announcement): bool => $announcement->reads->isEmpty())->count();
    }

    public function markRead(User $user, Announcement $announcement): void
    {
        abort_unless($this->eligible($user, $announcement) && $this->timeVisible($announcement), 404);
        AnnouncementRead::query()->firstOrCreate(['announcement_id' => $announcement->id, 'user_id' => $user->id], ['read_at' => now()]);
    }

    public function canView(User $user, Announcement $announcement): bool
    {
        return $this->timeVisible($announcement) && $this->eligible($user, $announcement);
    }

    /** @return array<string, mixed> */
    public function payload(Announcement $announcement, ?User $user = null): array
    {
        $announcement->loadMissing('author:id,name');

        return [
            'id' => $announcement->id, 'title' => $announcement->title, 'body' => $announcement->body,
            'category' => $announcement->category, 'priority' => $announcement->priority, 'state' => $announcement->state,
            'audience_type' => $announcement->audience_type, 'publish_at' => $announcement->publish_at?->timezone('Africa/Lagos')->toIso8601String(),
            'expires_at' => $announcement->expires_at?->timezone('Africa/Lagos')->toIso8601String(),
            'author' => $announcement->author === null ? 'Keystone British Schools' : $announcement->author->name,
            'related_route' => $announcement->related_route,
            'related_href' => $this->relatedHref($announcement->related_route),
            'is_read' => $user === null ? false : $announcement->reads()->where('user_id', $user->id)->exists(),
        ];
    }

    /** @param array<string, mixed> $data
     * @return array<string, mixed> */
    private function attributes(User $actor, array $data, string $state): array
    {
        return [
            'title' => trim((string) $data['title']),
            'body' => trim(strip_tags((string) $data['body'])),
            'category' => trim((string) ($data['category'] ?? 'General School Information')),
            'priority' => (string) ($data['priority'] ?? 'normal'),
            'audience_type' => (string) $data['audience_type'],
            'audience_id' => isset($data['audience_id']) && $data['audience_id'] !== '' ? (int) $data['audience_id'] : null,
            'academic_session_id' => isset($data['academic_session_id']) && $data['academic_session_id'] !== '' ? (int) $data['academic_session_id'] : null,
            'school_term_id' => isset($data['school_term_id']) && $data['school_term_id'] !== '' ? (int) $data['school_term_id'] : null,
            'related_route' => $data['related_route'] ?? null,
            'publish_at' => $data['publish_at'] ?? null,
            'expires_at' => $data['expires_at'] ?? null,
            'state' => $state,
            'author_user_id' => $actor->id,
            'created_by_user_id' => $actor->id,
            'updated_by_user_id' => $actor->id,
        ];
    }

    /** @param array<string, mixed> $data */
    private function assertCanAuthor(User $actor, array $data): void
    {
        if ($actor->can_manage_announcements) {
            return;
        }
        abort_unless($actor->can_author_class_announcements, 403);
        abort_unless((string) ($data['audience_type'] ?? '') === Announcement::AUDIENCE_OFFERING, 403, 'Teachers may target only assigned offerings.');
        $teacher = TeacherRecord::query()->where('user_id', $actor->id)->whereNotNull('activated_at')->whereNull('deactivated_at')->first();
        abort_if($teacher === null || ! TeachingAssignment::query()->where('teacher_record_id', $teacher->id)->where('academic_offering_id', (int) ($data['audience_id'] ?? 0))->where('status', TeachingAssignment::STATUS_ASSIGNED)->where('current_marker', 1)->exists(), 403, 'This offering is not assigned to you.');
    }

    private function timeVisible(Announcement $announcement): bool
    {
        return in_array($announcement->state, [Announcement::STATE_PUBLISHED, Announcement::STATE_SCHEDULED], true)
            && $announcement->publish_at !== null && $announcement->publish_at->isPast()
            && ($announcement->expires_at === null || $announcement->expires_at->isFuture())
            && $announcement->archived_at === null;
    }

    private function eligible(User $user, Announcement $announcement): bool
    {
        if (! $user->hasVerifiedEmail()) {
            return false;
        }

        return match ($announcement->audience_type) {
            Announcement::AUDIENCE_ALL => $this->hasSchoolMembership($user),
            Announcement::AUDIENCE_STUDENTS => StudentRecord::query()->where('user_id', $user->id)->whereNotNull('activated_at')->exists(),
            Announcement::AUDIENCE_PARENTS => GuardianRecord::query()->where('user_id', $user->id)->whereNotNull('verified_at')->whereNotNull('activated_at')->exists(),
            Announcement::AUDIENCE_STAFF => $this->isStaff($user),
            Announcement::AUDIENCE_GRADE => $this->studentInGrade($user, (int) $announcement->audience_id, $announcement->academic_session_id),
            Announcement::AUDIENCE_OFFERING => $this->studentInOffering($user, (int) $announcement->audience_id, $announcement->academic_session_id) || $this->teacherInOffering($user, (int) $announcement->audience_id),
            Announcement::AUDIENCE_STUDENT => $this->isStudentOrGuardianOf($user, (int) $announcement->audience_id),
            default => false,
        };
    }

    private function hasSchoolMembership(User $user): bool
    {
        return $this->isStaff($user)
            || StudentRecord::query()->where('user_id', $user->id)->whereNotNull('activated_at')->exists()
            || GuardianRecord::query()->where('user_id', $user->id)->whereNotNull('verified_at')->whereNotNull('activated_at')->exists();
    }

    private function isStaff(User $user): bool
    {
        return TeacherRecord::query()->where('user_id', $user->id)->whereNotNull('activated_at')->whereNull('deactivated_at')->exists()
            || $user->can_access_administrative_portal || $user->can_manage_announcements || $user->can_review_announcements || $user->can_publish_announcements;
    }

    private function studentInGrade(User $user, int $gradeId, ?int $sessionId): bool
    {
        return $this->enrolledStudentQuery($user, $sessionId)->where('school_grade_id', $gradeId)->exists()
            || $this->guardianEnrollmentQuery($user, $sessionId)->where('school_grade_id', $gradeId)->exists();
    }

    private function studentInOffering(User $user, int $offeringId, ?int $sessionId): bool
    {
        $offering = AcademicOffering::query()->find($offeringId);
        if ($offering === null || ($sessionId !== null && $offering->academic_session_id !== $sessionId)) {
            return false;
        }

        return $this->enrolledStudentQuery($user, $offering->academic_session_id)->where('school_grade_id', $offering->school_grade_id)->exists()
            || $this->guardianEnrollmentQuery($user, $offering->academic_session_id)->where('school_grade_id', $offering->school_grade_id)->exists();
    }

    private function teacherInOffering(User $user, int $offeringId): bool
    {
        return TeachingAssignment::query()->where('academic_offering_id', $offeringId)->where('status', TeachingAssignment::STATUS_ASSIGNED)->where('current_marker', 1)->whereHas('teacherRecord', fn ($q) => $q->where('user_id', $user->id)->whereNotNull('activated_at')->whereNull('deactivated_at'))->exists();
    }

    private function isStudentOrGuardianOf(User $user, int $studentId): bool
    {
        return StudentRecord::query()->whereKey($studentId)->where('user_id', $user->id)->whereNotNull('activated_at')->exists()
            || GuardianStudentLink::query()->where('student_record_id', $studentId)->whereNull('revoked_at')->whereHas('guardianRecord', fn ($q) => $q->where('user_id', $user->id)->whereNotNull('verified_at')->whereNotNull('activated_at'))->exists();
    }

    /** @return Builder<StudentEnrollment> */
    private function enrolledStudentQuery(User $user, ?int $sessionId): Builder
    {
        return StudentEnrollment::query()->where('status', StudentEnrollment::STATUS_ENROLLED)->where('current_marker', 1)->when($sessionId, fn ($q) => $q->where('academic_session_id', $sessionId))->whereHas('studentRecord', fn ($q) => $q->where('user_id', $user->id)->whereNotNull('activated_at'));
    }

    /** @return Builder<StudentEnrollment> */
    private function guardianEnrollmentQuery(User $user, ?int $sessionId): Builder
    {
        return StudentEnrollment::query()->where('status', StudentEnrollment::STATUS_ENROLLED)->where('current_marker', 1)->when($sessionId, fn ($q) => $q->where('academic_session_id', $sessionId))->whereHas('studentRecord.guardianLinks', fn ($q) => $q->whereNull('revoked_at')->whereHas('guardianRecord', fn ($guardian) => $guardian->where('user_id', $user->id)->whereNotNull('verified_at')->whereNotNull('activated_at')));
    }

    private function version(Announcement $announcement, User $actor): void
    {
        AnnouncementVersion::query()->create(['announcement_id' => $announcement->id, 'version_number' => (int) $announcement->versions()->max('version_number') + 1, 'created_by_user_id' => $actor->id, 'snapshot' => ['title' => $announcement->title, 'body' => $announcement->body, 'category' => $announcement->category, 'priority' => $announcement->priority, 'audience_type' => $announcement->audience_type, 'audience_id' => $announcement->audience_id, 'publish_at' => $announcement->publish_at?->toIso8601String(), 'expires_at' => $announcement->expires_at?->toIso8601String()], 'created_at' => now()]);
    }

    /** @param array<string, mixed>|null $context */
    private function event(Announcement $announcement, User $actor, string $action, ?string $from, ?string $to, ?array $context = null): void
    {
        AnnouncementEvent::query()->create(['announcement_id' => $announcement->id, 'actor_user_id' => $actor->id, 'action' => $action, 'from_state' => $from, 'to_state' => $to, 'context' => $context, 'created_at' => now()]);
    }

    private function relatedHref(?string $route): ?string
    {
        return match ($route) {
            'student.timetable' => '/student/timetable',
            'staff.timetable' => '/staff/timetable',
            'student.lessons' => '/student/lessons',
            'student.assignments' => '/student/assignments',
            'student.examinations' => '/student/examinations',
            'parent.portal' => '/parent',
            'admin.timetables' => '/admin/timetables',
            default => null,
        };
    }
}
