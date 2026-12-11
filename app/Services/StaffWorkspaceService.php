<?php

namespace App\Services;

use App\Models\AcademicSession;
use App\Models\StaffAttendanceRecord;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;

final class StaffWorkspaceService
{
    /** @return array<string,mixed> */
    public function dashboard(User $user): array
    {
        $teacher = TeacherRecord::query()->where('user_id', $user->id)->whereNotNull('activated_at')->whereNull('deactivated_at')->first();
        $session = AcademicSession::query()->where('current_marker', 1)->first();
        $assignments = $teacher === null || $session === null
            ? collect()
            : TeachingAssignment::query()->with(['academicOffering.schoolGrade:id,name,code', 'academicOffering.subject:id,name,code', 'academicOffering.academicSession:id,name'])
                ->where('teacher_record_id', $teacher->id)->where('current_marker', 1)->where('status', TeachingAssignment::STATUS_ASSIGNED)
                ->whereHas('academicOffering', fn ($query) => $query->where('academic_session_id', $session->id))->get();

        $classes = $assignments->groupBy(fn (TeachingAssignment $assignment): string => (string) $assignment->academicOffering->school_grade_id)
            ->map(fn ($group): array => [
                'grade' => $group->first()->academicOffering->schoolGrade->name,
                'session' => $group->first()->academicOffering->academicSession->name,
                'subjects' => $group->map(fn (TeachingAssignment $assignment): string => $assignment->academicOffering->subject->name)->unique()->values()->all(),
            ])->values()->all();

        $responsibilities = [];
        if ($teacher !== null) {
            $responsibilities[] = 'Subject teaching';
        }
        foreach ($this->capabilityLabels($user) as $label) {
            $responsibilities[] = $label;
        }

        return [
            'staff' => [
                'name' => $teacher === null ? $user->name : trim($teacher->first_name.' '.$teacher->last_name),
                'first_name' => $teacher === null ? str($user->name)->before(' ')->toString() : $teacher->first_name,
                'email' => $user->email,
                'is_teacher' => $teacher !== null,
            ],
            'current_session' => $session === null ? null : ['id' => $session->id, 'name' => $session->name],
            'responsibilities' => array_values(array_unique($responsibilities)),
            'assignments' => $assignments->map(fn (TeachingAssignment $assignment): array => [
                'subject' => $assignment->academicOffering->subject->name,
                'grade' => $assignment->academicOffering->schoolGrade->name,
            ])->values()->all(),
            'classes' => $classes,
            'attendance' => $teacher === null ? null : $this->attendance($teacher),
            'modules' => $this->modules($user, $teacher !== null),
        ];
    }

    /** @return array<string,mixed>|null */
    private function attendance(TeacherRecord $teacher): ?array
    {
        $record = StaffAttendanceRecord::query()->where('teacher_record_id', $teacher->id)->latest('checked_in_at')->first();

        return $record === null ? null : ['date' => $record->attendance_date->toDateString(), 'status' => $record->status, 'checked_in_at' => $record->checked_in_at->toIso8601String()];
    }

    /** @return list<string> */
    private function capabilityLabels(User $user): array
    {
        return array_values(array_filter([
            $user->can_issue_student_activations ? 'Student account administration' : null,
            $user->can_manage_academic_enrollment ? 'Academic administration' : null,
            $user->can_provision_teacher_accounts || $user->can_manage_teaching_assignments ? 'Staff and teaching assignments' : null,
            $user->can_manage_staff_attendance ? 'Attendance administration' : null,
            $user->can_approve_examinations ? 'Examination approval' : null,
            $user->can_manage_website_content ? 'Public content publishing' : null,
            $user->can_manage_learning_library ? 'Digital library publishing' : null,
            $user->can_manage_practice_questions || $user->can_publish_practice_questions ? 'Practice question publishing' : null,
            $user->can_provision_guardian_accounts ? 'Guardian account administration' : null,
            $user->can_review_lessons ? 'Lesson review' : null,
            $user->can_publish_lessons ? 'Lesson publishing' : null,
            $user->can_manage_timetables || $user->can_review_timetables || $user->can_publish_timetables ? 'Timetable management' : null,
            $user->can_manage_announcements || $user->can_review_announcements || $user->can_publish_announcements || $user->can_author_class_announcements ? 'School announcements' : null,
        ]));
    }

    /** @return list<array<string,mixed>> */
    private function modules(User $user, bool $isTeacher): array
    {
        $modules = [];
        $add = function (string $key, string $label, string $description, string $href, bool $enabled = true) use (&$modules): void {
            $modules[] = compact('key', 'label', 'description', 'href', 'enabled');
        };
        if ($isTeacher) {
            $add('classes', 'My classes', 'Authorized rosters from current teaching assignments.', '/teacher#classes');
            $add('subjects', 'My subjects', 'Assigned subject offerings in the current session.', '/teacher#subjects');
            $add('assignments', 'Assignments', 'Draft, publish and review assigned learning work.', '/teacher/assignments');
            $add('teacher-examinations', 'Examination authoring', 'Prepare assigned examination drafts.', '/teacher/examinations');
            $add('attendance', 'Attendance', 'Register attendance through the approved onsite workflow.', '/teacher/attendance');
        }
        if ($user->can_manage_academic_enrollment) {
            $add('academics', 'Academic management', 'Sessions, offerings and verified enrollments.', '/staff/academics');
        }
        if ($user->can_provision_teacher_accounts || $user->can_manage_teaching_assignments) {
            $add('staff', 'Staff administration', 'Authorized teacher accounts and assignments.', '/staff/teachers');
        }
        if ($user->can_manage_staff_attendance) {
            $add('attendance-admin', 'Attendance register', 'Attendance points, workdays, exceptions and corrections.', '/staff/attendance');
        }
        if ($user->can_approve_examinations) {
            $add('examination-approval', 'Examination approval', 'Review, approve and schedule submitted papers.', '/staff/examinations');
        }
        if ($user->can_manage_learning_library) {
            $add('library', 'Library management', 'Curate and publish the Digital Library.', '/staff/library');
        }
        if ($user->can_manage_practice_questions || $user->can_publish_practice_questions) {
            $add('practice', 'Practice questions', 'Author, review and publish approved practice content.', '/staff/practice-questions');
        }
        if ($user->can_manage_website_content) {
            $add('website', 'Website publishing', 'Manage approved public school content.', '/staff/website');
        }
        if ($user->can_issue_student_activations) {
            $add('student-activation', 'Student accounts', 'Issue authorized student activation credentials.', '/staff/student-activations');
        }
        if ($user->can_provision_guardian_accounts) {
            $add('guardians', 'Guardian accounts', 'Manage authorized guardian invitations and links.', '/staff/guardians');
        }
        if ($isTeacher || $user->can_review_lessons || $user->can_publish_lessons) {
            $add('lessons', 'Lesson management', 'Author, review and publish structured learning materials.', '/staff/lessons');
        }
        if ($isTeacher) {
            $add('timetable', 'My timetable', 'Published teaching schedule for your assigned classes.', '/staff/timetable');
        }
        if ($user->can_manage_timetables || $user->can_review_timetables || $user->can_publish_timetables) {
            $add('timetables', 'Timetable management', 'Configure, review and publish academic schedules.', '/admin/timetables');
        }
        if ($user->can_manage_announcements || $user->can_review_announcements || $user->can_publish_announcements || $user->can_author_class_announcements) {
            $add('announcements', 'School announcements', 'Read authorized notices and author assigned-class drafts.', '/staff/announcements');
        }

        return $modules;
    }
}
