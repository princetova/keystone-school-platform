<?php

namespace App\Providers;

use App\Models\ExaminationAttempt;
use App\Models\ExaminationDraft;
use App\Models\ExaminationResultVersion;
use App\Models\GuardianRecord;
use App\Models\Lesson;
use App\Models\LibraryBook;
use App\Models\PracticeQuestion;
use App\Models\StudentRecord;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Models\WebsiteContent;
use App\Policies\ExaminationAttemptPolicy;
use App\Policies\ExaminationDraftPolicy;
use App\Policies\ExaminationResultVersionPolicy;
use App\Policies\GuardianRecordPolicy;
use App\Policies\LessonPolicy;
use App\Policies\LibraryBookPolicy;
use App\Policies\PracticeQuestionPolicy;
use App\Policies\StudentRecordPolicy;
use App\Policies\TeacherRecordPolicy;
use App\Policies\TeachingAssignmentPolicy;
use App\Policies\WebsiteContentPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-admission-enquiries', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_admission_enquiries);
        Gate::policy(GuardianRecord::class, GuardianRecordPolicy::class);
        Gate::policy(ExaminationDraft::class, ExaminationDraftPolicy::class);
        Gate::policy(ExaminationAttempt::class, ExaminationAttemptPolicy::class);
        Gate::policy(ExaminationResultVersion::class, ExaminationResultVersionPolicy::class);
        Gate::policy(StudentRecord::class, StudentRecordPolicy::class);
        Gate::policy(TeacherRecord::class, TeacherRecordPolicy::class);
        Gate::policy(TeachingAssignment::class, TeachingAssignmentPolicy::class);
        Gate::policy(WebsiteContent::class, WebsiteContentPolicy::class);
        Gate::policy(LibraryBook::class, LibraryBookPolicy::class);
        Gate::policy(Lesson::class, LessonPolicy::class);
        Gate::policy(PracticeQuestion::class, PracticeQuestionPolicy::class);
        Gate::define(
            'manage-academic-enrollment',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_academic_enrollment,
        );
        Gate::define(
            'provision-teacher-accounts',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_provision_teacher_accounts,
        );
        Gate::define(
            'manage-teaching-assignments',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_teaching_assignments,
        );
        Gate::define(
            'access-teacher-administration',
            fn (User $user): bool => $user->hasVerifiedEmail()
                && ($user->can_provision_teacher_accounts || $user->can_manage_teaching_assignments),
        );
        Gate::define(
            'access-administrative-portal',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_access_administrative_portal,
        );
        Gate::define(
            'review-examination-results',
            fn (User $user): bool => $user->hasVerifiedEmail()
                && $user->can_access_administrative_portal
                && $user->can_review_examination_results,
        );
        Gate::define(
            'approve-examination-results',
            fn (User $user): bool => $user->hasVerifiedEmail()
                && $user->can_access_administrative_portal
                && $user->can_approve_examination_results,
        );
        Gate::define(
            'monitor-examinations',
            fn (User $user): bool => $user->hasVerifiedEmail()
                && $user->can_access_administrative_portal
                && $user->can_approve_examinations,
        );
        Gate::define(
            'publish-examination-results',
            fn (User $user): bool => $user->hasVerifiedEmail()
                && $user->can_access_administrative_portal
                && $user->can_publish_examination_results,
        );
        Gate::define(
            'access-staff-portal',
            fn (User $user): bool => $user->hasVerifiedEmail()
                && (TeacherRecord::query()
                    ->where('user_id', $user->id)
                    ->whereNotNull('activated_at')
                    ->whereNull('deactivated_at')
                    ->exists()
                    || $user->can_issue_student_activations
                    || $user->can_manage_academic_enrollment
                    || $user->can_provision_teacher_accounts
                    || $user->can_manage_teaching_assignments
                    || $user->can_manage_staff_attendance
                    || $user->can_approve_examinations
                    || $user->can_manage_website_content
                    || $user->can_manage_learning_library
                    || $user->can_manage_practice_questions
                    || $user->can_publish_practice_questions
                    || $user->can_provision_guardian_accounts
                    || $user->can_review_examination_results
                    || $user->can_approve_examination_results
                    || $user->can_publish_examination_results
                    || $user->can_review_lessons
                    || $user->can_publish_lessons
                    || $user->can_manage_timetables
                    || $user->can_review_timetables
                    || $user->can_publish_timetables
                    || $user->can_manage_announcements
                    || $user->can_review_announcements
                    || $user->can_publish_announcements
                    || $user->can_author_class_announcements
                    || $user->can_manage_fee_structures
                    || $user->can_review_fee_structures
                    || $user->can_issue_invoices
                    || $user->can_manage_financial_adjustments
                    || $user->can_record_payments
                    || $user->can_verify_payments
                    || $user->can_view_finance_reports
                    || $user->can_access_administrative_portal),
        );
        Gate::define('manage-timetables', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_timetables);
        Gate::define('review-timetables', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_review_timetables);
        Gate::define('publish-timetables', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_publish_timetables);
        Gate::define(
            'access-timetable-management',
            fn (User $user): bool => $user->hasVerifiedEmail()
                && $user->can_access_administrative_portal
                && ($user->can_manage_timetables || $user->can_review_timetables || $user->can_publish_timetables),
        );
        Gate::define('manage-announcements', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_announcements);
        Gate::define('review-announcements', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_review_announcements);
        Gate::define('publish-announcements', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_publish_announcements);
        Gate::define('author-class-announcements', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_author_class_announcements);
        Gate::define(
            'access-announcement-management',
            fn (User $user): bool => $user->hasVerifiedEmail()
                && ($user->can_access_administrative_portal || $user->can_manage_announcements || $user->can_author_class_announcements),
        );
        Gate::define('manage-fee-structures', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_fee_structures);
        Gate::define('review-fee-structures', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_review_fee_structures);
        Gate::define('issue-invoices', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_issue_invoices);
        Gate::define('manage-financial-adjustments', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_financial_adjustments);
        Gate::define('record-payments', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_record_payments);
        Gate::define('verify-payments', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_verify_payments);
        Gate::define('view-finance-reports', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_view_finance_reports);
        Gate::define('access-finance', fn (User $user): bool => $user->hasVerifiedEmail() && ($user->can_manage_fee_structures || $user->can_review_fee_structures || $user->can_issue_invoices || $user->can_manage_financial_adjustments || $user->can_record_payments || $user->can_verify_payments || $user->can_view_finance_reports));
        Gate::define(
            'manage-staff-attendance',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_staff_attendance,
        );
        Gate::define(
            'approve-examinations',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_approve_examinations,
        );
        Gate::define(
            'manage-website-content',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_website_content,
        );
        Gate::define(
            'manage-learning-library',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_learning_library,
        );
        Gate::define(
            'manage-practice-questions',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_manage_practice_questions,
        );
        Gate::define(
            'publish-practice-questions',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_publish_practice_questions,
        );
        Gate::define('review-lessons', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_review_lessons);
        Gate::define('publish-lessons', fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_publish_lessons);
        Gate::define(
            'access-practice-questions',
            fn (User $user): bool => $user->hasVerifiedEmail()
                && ($user->can_manage_practice_questions || $user->can_publish_practice_questions),
        );
        Gate::define(
            'provision-guardian-accounts',
            fn (User $user): bool => $user->hasVerifiedEmail() && $user->can_provision_guardian_accounts,
        );
        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
