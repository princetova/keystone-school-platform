<?php

namespace App\Services;

use App\Models\AcademicSession;
use App\Models\Announcement;
use App\Models\ExaminationDraft;
use App\Models\ExaminationResultVersion;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\FinancialAdjustment;
use App\Models\Lesson;
use App\Models\LibraryBook;
use App\Models\PracticeQuestion;
use App\Models\StaffAttendanceRecord;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\Timetable;
use App\Models\User;
use App\Models\WebsiteContent;
use Carbon\CarbonImmutable;

final class AdministrativeWorkspaceService
{
    /** @return array<string, mixed> */
    public function dashboard(User $user): array
    {
        $academic = $user->can_manage_academic_enrollment;
        $students = $user->can_issue_student_activations || $academic;
        $staff = $user->can_provision_teacher_accounts || $user->can_manage_teaching_assignments || $user->can_manage_staff_attendance;
        $guardians = $user->can_provision_guardian_accounts;
        $examinations = $user->can_approve_examinations;
        $results = $user->can_review_examination_results;
        $website = $user->can_manage_website_content;
        $library = $user->can_manage_learning_library;
        $practice = $user->can_manage_practice_questions || $user->can_publish_practice_questions;
        $timetables = $user->can_manage_timetables || $user->can_review_timetables || $user->can_publish_timetables;
        $announcements = $user->can_manage_announcements || $user->can_review_announcements || $user->can_publish_announcements;
        $lessons = $user->can_review_lessons || $user->can_publish_lessons;
        $finance = $user->can_manage_fee_structures || $user->can_review_fee_structures || $user->can_issue_invoices || $user->can_manage_financial_adjustments || $user->can_record_payments || $user->can_verify_payments || $user->can_view_finance_reports;
        $session = AcademicSession::query()->where('current_marker', 1)->first();

        return [
            'administrator' => [
                'name' => $user->name,
                'first_name' => str($user->name)->before(' ')->toString(),
                'email' => $user->email,
            ],
            'current_session' => $session === null ? null : ['id' => $session->id, 'name' => $session->name],
            'overview' => [
                'students' => $students ? [
                    'available' => true,
                    'primary' => StudentRecord::query()->whereNotNull('registration_number')->count(),
                    'secondary' => StudentRecord::query()->whereNotNull('activated_at')->count(),
                    'primary_label' => 'Verified students',
                    'secondary_label' => 'Activated accounts',
                ] : $this->unavailable('Student records require student-account or academic authorization.'),
                'staff' => $staff ? [
                    'available' => true,
                    'primary' => TeacherRecord::query()->whereNotNull('activated_at')->whereNull('deactivated_at')->count(),
                    'secondary' => $user->can_manage_staff_attendance
                        ? StaffAttendanceRecord::query()->whereDate('attendance_date', CarbonImmutable::now(config('keystone.attendance.timezone'))->toDateString())->count()
                        : TeachingAssignment::query()->where('status', TeachingAssignment::STATUS_ASSIGNED)->where('current_marker', 1)->count(),
                    'primary_label' => 'Active staff records',
                    'secondary_label' => $user->can_manage_staff_attendance ? 'Check-ins today' : 'Current assignments',
                ] : $this->unavailable('Staff records require an existing staff-management capability.'),
                'academics' => $academic ? [
                    'available' => true,
                    'primary' => AcademicSession::query()->count(),
                    'secondary' => $session === null ? 0 : StudentEnrollment::query()->where('academic_session_id', $session->id)->where('current_marker', 1)->count(),
                    'primary_label' => 'Academic sessions',
                    'secondary_label' => 'Current enrollments',
                ] : $this->unavailable('Academic figures require academic-enrollment authorization.'),
                'examinations' => $examinations ? [
                    'available' => true,
                    'primary' => ExaminationDraft::query()->where('state', ExaminationDraft::STATE_SUBMITTED)->count(),
                    'secondary' => ExaminationDraft::query()->where('state', ExaminationDraft::STATE_SCHEDULED)->count(),
                    'primary_label' => 'Awaiting approval',
                    'secondary_label' => 'Scheduled papers',
                ] : $this->unavailable('Examination information requires approval authorization.'),
                'results' => $results ? [
                    'available' => true,
                    'primary' => ExaminationResultVersion::query()->where('status', ExaminationResultVersion::STATUS_AWAITING_ADMIN_REVIEW)->count(),
                    'secondary' => ExaminationResultVersion::query()->where('status', ExaminationResultVersion::STATUS_PUBLISHED)->count(),
                    'primary_label' => 'Results awaiting review',
                    'secondary_label' => 'Published snapshots',
                ] : $this->unavailable('Result information requires examination-result review authorization.'),
                'website' => $website ? [
                    'available' => true,
                    'primary' => WebsiteContent::query()->where('status', WebsiteContent::STATUS_DRAFT)->count(),
                    'secondary' => WebsiteContent::query()->where('status', WebsiteContent::STATUS_PUBLISHED)->count(),
                    'primary_label' => 'Draft entries',
                    'secondary_label' => 'Published entries',
                ] : $this->unavailable('Website information requires publishing authorization.'),
                'resources' => ($library || $practice) ? [
                    'available' => true,
                    'primary' => $library ? LibraryBook::query()->whereIn('status', [LibraryBook::STATUS_DRAFT, LibraryBook::STATUS_REVIEW])->count() : PracticeQuestion::query()->where('status', PracticeQuestion::STATUS_REVIEW)->count(),
                    'secondary' => $practice ? PracticeQuestion::query()->where('status', PracticeQuestion::STATUS_REVIEW)->count() : LibraryBook::query()->where('status', LibraryBook::STATUS_PUBLISHED)->count(),
                    'primary_label' => $library ? 'Library items in review' : 'Questions in review',
                    'secondary_label' => $practice ? 'Questions in review' : 'Published books',
                ] : $this->unavailable('Learning-resource information requires a library or practice capability.'),
                'timetables' => $timetables ? [
                    'available' => true,
                    'primary' => Timetable::query()->whereIn('state', [Timetable::DRAFT, Timetable::READY_FOR_REVIEW])->count(),
                    'secondary' => Timetable::query()->where('state', Timetable::PUBLISHED)->count(),
                    'primary_label' => 'Schedules in workflow', 'secondary_label' => 'Published schedules',
                ] : $this->unavailable('Timetable information requires timetable-management authorization.'),
                'announcements' => $announcements ? [
                    'available' => true,
                    'primary' => Announcement::query()->whereIn('state', [Announcement::STATE_DRAFT, Announcement::STATE_SUBMITTED, Announcement::STATE_UNDER_REVIEW])->count(),
                    'secondary' => Announcement::query()->whereIn('state', [Announcement::STATE_PUBLISHED, Announcement::STATE_SCHEDULED])->count(),
                    'primary_label' => 'Announcements in workflow', 'secondary_label' => 'Published notices',
                ] : $this->unavailable('Announcement information requires announcement-management authorization.'),
                'finance' => $finance ? [
                    'available' => true,
                    'primary' => FeeInvoice::query()->where('state', FeeInvoice::STATE_ISSUED)->count(),
                    'secondary' => FeePayment::query()->where('state', FeePayment::STATE_PENDING)->count(),
                    'primary_label' => 'Issued invoices', 'secondary_label' => 'Payments awaiting verification',
                ] : $this->unavailable('Finance information requires an explicit finance capability.'),
            ],
            'responsibilities' => $this->responsibilities($user),
            'pending_actions' => $this->pendingActions($user, (bool) $lessons, (bool) $timetables, (bool) $announcements, (bool) $finance, (bool) $examinations, (bool) $results),
            'modules' => $this->modules($user),
            'unavailable_modules' => [
                ...($finance ? [] : [['key' => 'finance', 'label' => 'Finance and fees', 'reason' => 'Finance access requires an explicit capability.']]),
                ['key' => 'reports', 'label' => 'Advanced reports', 'reason' => 'No approved reporting and retention specification exists.'],
                ['key' => 'role-provisioning', 'label' => 'Role provisioning', 'reason' => 'Administrator elevation remains an explicitly controlled infrastructure task.'],
                ...($user->can_approve_examinations ? [] : [['key' => 'exam-monitoring', 'label' => 'Examination monitoring', 'reason' => 'Live monitoring requires the explicit examination-approval capability.']]),
            ],
        ];
    }

    /** @return list<array{key:string,label:string,count:int,href:string,description:string}> */
    private function pendingActions(User $user, bool $lessons, bool $timetables, bool $announcements, bool $finance, bool $examinations, bool $results): array
    {
        $items = [];
        $add = function (string $key, string $label, int $count, string $href, string $description) use (&$items): void {
            if ($count > 0) {
                $items[] = compact('key', 'label', 'count', 'href', 'description');
            }
        };
        if ($examinations) {
            $add('examinations', 'Examinations awaiting approval', ExaminationDraft::query()->where('state', ExaminationDraft::STATE_SUBMITTED)->count(), '/staff/examinations', 'Submitted papers requiring an authorized decision.');
        }
        if ($results) {
            $add('results', 'Results awaiting moderation', ExaminationResultVersion::query()->where('status', ExaminationResultVersion::STATUS_AWAITING_ADMIN_REVIEW)->count(), '/admin/results', 'Immutable result snapshots awaiting review.');
        }
        if ($lessons) {
            $add('lessons', 'Lessons awaiting review', Lesson::query()->whereIn('state', [Lesson::STATE_SUBMITTED, Lesson::STATE_UNDER_REVIEW])->count(), '/staff/lessons', 'Structured lesson material in the review workflow.');
        }
        if ($timetables) {
            $add('timetables', 'Timetables awaiting review', Timetable::query()->whereIn('state', [Timetable::DRAFT, Timetable::READY_FOR_REVIEW])->count(), '/admin/timetables', 'Schedule versions that are not yet published.');
        }
        if ($announcements) {
            $add('announcements', 'Announcements in workflow', Announcement::query()->whereIn('state', [Announcement::STATE_DRAFT, Announcement::STATE_SUBMITTED, Announcement::STATE_UNDER_REVIEW])->count(), '/admin/announcements', 'Private notices requiring review or publication.');
        }
        if ($finance) {
            $add('payments', 'Payments awaiting verification', FeePayment::query()->where('state', FeePayment::STATE_PENDING)->count(), '/admin/finance', 'Manual payments remain outside the ledger until verified.');
            $add('adjustments', 'Financial adjustments awaiting approval', FinancialAdjustment::query()->where('state', FinancialAdjustment::STATE_PENDING)->count(), '/admin/finance', 'Discounts, credits and corrections require an authorized decision.');
        }

        return $items;
    }

    /** @return array{available:bool,primary:null,secondary:null,primary_label:string,secondary_label:string,reason:string} */
    private function unavailable(string $reason): array
    {
        return ['available' => false, 'primary' => null, 'secondary' => null, 'primary_label' => 'Unavailable', 'secondary_label' => 'Pending approval', 'reason' => $reason];
    }

    /** @return list<string> */
    private function responsibilities(User $user): array
    {
        $announcements = $user->can_manage_announcements || $user->can_review_announcements || $user->can_publish_announcements;
        $finance = $user->can_manage_fee_structures || $user->can_review_fee_structures || $user->can_issue_invoices || $user->can_manage_financial_adjustments || $user->can_record_payments || $user->can_verify_payments || $user->can_view_finance_reports;

        return array_values(array_filter([
            $user->can_manage_academic_enrollment ? 'Academic records and enrollment' : null,
            $user->can_issue_student_activations ? 'Student identity activation' : null,
            $user->can_provision_guardian_accounts ? 'Guardian relationships' : null,
            $user->can_provision_teacher_accounts || $user->can_manage_teaching_assignments ? 'Staff and teaching assignments' : null,
            $user->can_manage_staff_attendance ? 'Staff attendance administration' : null,
            $user->can_approve_examinations ? 'Examination approval and scheduling' : null,
            $user->can_review_examination_results ? 'Examination result moderation' : null,
            $user->can_manage_website_content ? 'Public website publishing' : null,
            $user->can_manage_learning_library ? 'Digital Library publishing' : null,
            $user->can_manage_practice_questions || $user->can_publish_practice_questions ? 'Practice-question publishing' : null,
            $user->can_manage_timetables || $user->can_review_timetables || $user->can_publish_timetables ? 'Timetable management' : null,
            $announcements ? 'School announcements' : null,
            $finance ? 'School fees and financial records' : null,
        ]));
    }

    /** @return list<array{key:string,label:string,description:string,href:string,enabled:bool}> */
    private function modules(User $user): array
    {
        $modules = [];
        $announcements = $user->can_manage_announcements || $user->can_review_announcements || $user->can_publish_announcements;
        $finance = $user->can_manage_fee_structures || $user->can_review_fee_structures || $user->can_issue_invoices || $user->can_manage_financial_adjustments || $user->can_record_payments || $user->can_verify_payments || $user->can_view_finance_reports;
        $add = function (string $key, string $label, string $description, string $href, bool $enabled = true) use (&$modules): void {
            $modules[] = compact('key', 'label', 'description', 'href', 'enabled');
        };

        if ($user->can_manage_academic_enrollment) {
            $add('academics', 'Academic management', 'Sessions, grades, subjects and verified enrollment.', '/staff/academics');
        }
        if ($user->can_issue_student_activations) {
            $add('students', 'Student accounts', 'Issue school-authorized registration identities and invitations.', '/staff/student-activations');
        }
        if ($user->can_provision_guardian_accounts) {
            $add('guardians', 'Guardian management', 'Authorize, invite and revoke verified family links.', '/staff/guardians');
        }
        if ($user->can_provision_teacher_accounts || $user->can_manage_teaching_assignments) {
            $add('staff', 'Staff and assignments', 'Manage authorized teacher records and teaching allocations.', '/staff/teachers');
        }
        if ($user->can_manage_staff_attendance) {
            $add('attendance', 'Attendance register', 'Review attendance, exceptions and audited corrections.', '/staff/attendance');
        }
        if ($user->can_approve_examinations) {
            $add('examinations', 'Examination approval', 'Review, decide and schedule submitted papers.', '/staff/examinations');
            $add('exam-monitoring', 'Examination monitoring', 'Observe eligible participation without exposing answers or changing attempts.', '/admin/examinations/monitoring');
        }
        if ($user->can_review_examination_results) {
            $add('results', 'Results centre', 'Moderate, approve and explicitly publish immutable result snapshots.', '/admin/results');
        }
        if ($user->can_manage_website_content) {
            $add('website', 'Website management', 'Manage approved news, events and school-life publishing.', '/staff/website');
        }
        if ($finance) {
            $add('finance', 'Finance and fees', 'Configure approved schedules, invoices, verified payments and balances.', '/admin/finance');
        }
        if ($user->can_manage_learning_library) {
            $add('library', 'Digital Library', 'Review and publish approved library content.', '/staff/library');
        }
        if ($user->can_manage_practice_questions || $user->can_publish_practice_questions) {
            $add('practice', 'Practice questions', 'Author, review and publish separate practice content.', '/staff/practice-questions');
        }
        if ($user->can_manage_timetables || $user->can_review_timetables || $user->can_publish_timetables) {
            $add('timetables', 'Timetable management', 'Configure, review and publish academic schedules.', '/admin/timetables');
        }
        if ($announcements) {
            $add('announcements', 'School announcements', 'Create, review and publish private school communication.', '/admin/announcements');
        }
        $add('staff-workspace', 'Staff workspace', 'Open the shared staff landing page.', '/staff', $user->can_access_administrative_portal);

        return $modules;
    }
}
