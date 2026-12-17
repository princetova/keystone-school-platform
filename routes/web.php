<?php

use App\Http\Controllers\Academics\AcademicManagementController;
use App\Http\Controllers\Admissions\AdmissionsInterestController;
use App\Http\Controllers\Admissions\ApplicantAccountController;
use App\Http\Controllers\Admissions\EnquiryManagementController;
use App\Http\Controllers\Admissions\PublicEnquiryController;
use App\Http\Controllers\Finance\FinanceController;
use App\Http\Controllers\Guardian\GuardianActivationController;
use App\Http\Controllers\Guardian\GuardianAdministrationController;
use App\Http\Controllers\Guardian\ParentFinanceController;
use App\Http\Controllers\Guardian\ParentWorkspaceController;
use App\Http\Controllers\Notifications\NotificationController;
use App\Http\Controllers\PublicNewsEventsController;
use App\Http\Controllers\PublicSchoolLifeController;
use App\Http\Controllers\Staff\AdministrativeWorkspaceController;
use App\Http\Controllers\Staff\AnnouncementController;
use App\Http\Controllers\Staff\AttendanceAdministrationController;
use App\Http\Controllers\Staff\ExaminationApprovalController;
use App\Http\Controllers\Staff\ExaminationMonitoringController;
use App\Http\Controllers\Staff\ExaminationResultController;
use App\Http\Controllers\Staff\LessonController;
use App\Http\Controllers\Staff\LibraryController as StaffLibraryController;
use App\Http\Controllers\Staff\PracticeQuestionController;
use App\Http\Controllers\Staff\StaffTimetableController;
use App\Http\Controllers\Staff\StaffWorkspaceController;
use App\Http\Controllers\Staff\TimetableController;
use App\Http\Controllers\Staff\WebsiteContentController;
use App\Http\Controllers\Student\AssignmentController as StudentAssignmentController;
use App\Http\Controllers\Student\ExaminationAttemptController;
use App\Http\Controllers\Student\ExaminationWorkspaceController;
use App\Http\Controllers\Student\LearningHubController;
use App\Http\Controllers\Student\LibraryController as StudentLibraryController;
use App\Http\Controllers\Student\PracticeCentreController;
use App\Http\Controllers\Student\QuizAcademyController;
use App\Http\Controllers\Student\StudentAcademicWorkspaceController;
use App\Http\Controllers\Student\StudentActivationAdministrationController;
use App\Http\Controllers\Student\StudentActivationController;
use App\Http\Controllers\Student\StudentLessonController;
use App\Http\Controllers\Student\StudentResultController;
use App\Http\Controllers\Student\StudentTimetableController;
use App\Http\Controllers\Student\StudentWorkspaceController;
use App\Http\Controllers\Teacher\AssignmentController as TeacherAssignmentController;
use App\Http\Controllers\Teacher\ExaminationController;
use App\Http\Controllers\Teacher\ExaminationImportController;
use App\Http\Controllers\Teacher\ExaminationScriptController;
use App\Http\Controllers\Teacher\StaffAttendanceController;
use App\Http\Controllers\Teacher\TeacherActivationController;
use App\Http\Controllers\Teacher\TeacherAdministrationController;
use App\Http\Controllers\Teacher\TeacherWorkspaceController;
use App\Http\Controllers\Teacher\TeachingAssignmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicNewsEventsController::class, 'home'])->name('home');
Route::get('/admissions/enquiry', [PublicEnquiryController::class, 'create'])->name('admissions.enquiry.create');
Route::post('/admissions/enquiry', [PublicEnquiryController::class, 'store'])->middleware('throttle:admission-enquiries')->name('admissions.enquiry.store');
Route::get('/admissions/enquiry/received', [PublicEnquiryController::class, 'received'])->name('admissions.enquiry.received');
Route::get('/admissions/enquiry/whatsapp/{line}', [PublicEnquiryController::class, 'whatsapp'])->whereIn('line', ['1', '2'])->name('admissions.enquiry.whatsapp');
Route::prefix('/admin/admission-enquiries')->name('admissions.manage.')->middleware(['auth', 'verified', 'can:manage-admission-enquiries'])->group(function () {
    Route::get('/', [EnquiryManagementController::class, 'index'])->name('index');
    Route::get('/{enquiry}', [EnquiryManagementController::class, 'show'])->whereNumber('enquiry')->name('show');
    Route::patch('/{enquiry}', [EnquiryManagementController::class, 'update'])->whereNumber('enquiry')->name('update');
    Route::post('/{enquiry}/notifications/retry', [EnquiryManagementController::class, 'retry'])->whereNumber('enquiry')->middleware('throttle:6,1')->name('retry');
});
Route::inertia('/the-school', 'public/TheSchool')->name('public.school');
Route::inertia('/academics', 'public/Academics')->name('public.academics');
Route::inertia('/admissions', 'public/Admissions')->name('public.admissions');
Route::inertia('/alumni', 'public/Alumni')->name('public.alumni');

// KEYSTONE PUBLIC EDITORIAL PAGES — PHASE 01O (start)
Route::get('/discover-keystone', [PublicNewsEventsController::class, 'home'])->name('public.discover');
Route::inertia('/academics/learning-journey', 'public/EditorialPage', ['page' => 'learning'])->name('public.learning');
Route::inertia('/boarding', 'public/EditorialPage', ['page' => 'boarding'])->name('public.boarding');
Route::inertia('/life-at-keystone', 'public/EditorialPage', ['page' => 'life'])->name('public.life');
Route::inertia('/health-and-safety', 'public/EditorialPage', ['page' => 'safety'])->name('public.safety');
Route::inertia('/admissions/plan-your-visit', 'public/EditorialPage', ['page' => 'visit'])->name('public.visit');
// KEYSTONE PUBLIC EDITORIAL PAGES — PHASE 01O (end)
Route::get('/news', [PublicNewsEventsController::class, 'news'])->name('news.index');
Route::get('/news-events/media/{media}', [PublicNewsEventsController::class, 'media'])->name('news-events.media');
Route::get('/news/{slug}', [PublicNewsEventsController::class, 'showNews'])->name('news.show');
Route::get('/events', [PublicNewsEventsController::class, 'events'])->name('events.index');
Route::get('/events/{slug}', [PublicNewsEventsController::class, 'showEvent'])->name('events.show');
Route::get('/school-life', [PublicSchoolLifeController::class, 'index'])->name('school-life.index');
Route::get('/school-life/media/{media}', [PublicSchoolLifeController::class, 'media'])->name('school-life.media');
Route::get('/school-life/{slug}', [PublicSchoolLifeController::class, 'show'])->name('school-life.show');

Route::middleware('guest')->group(function () {
    Route::get('/student/activate/{token}', [StudentActivationController::class, 'show'])
        ->name('student.activation.show');
    Route::post('/student/activate/{token}', [StudentActivationController::class, 'activate'])
        ->name('student.activation.activate');
    Route::get('/teacher/activate/{token}', [TeacherActivationController::class, 'show'])
        ->name('teacher.activation.show');
    Route::post('/teacher/activate/{token}', [TeacherActivationController::class, 'activate'])
        ->name('teacher.activation.activate');
    Route::get('/parent/activate/{token}', [GuardianActivationController::class, 'show'])
        ->name('parent.activation.show');
    Route::post('/parent/activate/{token}', [GuardianActivationController::class, 'activate'])
        ->name('parent.activation.activate');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::get('/staff', StaffWorkspaceController::class)->middleware('can:access-staff-portal')->name('staff.portal');
    Route::get('/admin', AdministrativeWorkspaceController::class)->middleware('can:access-administrative-portal')->name('admin.portal');
    Route::prefix('/admin/results')->name('admin.results.')->group(function () {
        Route::get('/', [ExaminationResultController::class, 'index'])->middleware('can:review-examination-results')->name('index');
        Route::get('/{result}', [ExaminationResultController::class, 'show'])->middleware('can:review-examination-results')->name('show');
        Route::post('/{result}/approve', [ExaminationResultController::class, 'approve'])->middleware('can:approve-examination-results')->name('approve');
        Route::post('/{result}/publish', [ExaminationResultController::class, 'publish'])->middleware('can:publish-examination-results')->name('publish');
        Route::post('/{result}/return', [ExaminationResultController::class, 'returnForCorrection'])->middleware('can:approve-examination-results')->name('return');
        Route::post('/{result}/withhold', [ExaminationResultController::class, 'withhold'])->middleware('can:approve-examination-results')->name('withhold');
    });
    Route::get('/admin/examinations/monitoring', ExaminationMonitoringController::class)
        ->middleware('can:monitor-examinations')
        ->name('admin.examinations.monitoring');
    Route::prefix('/admin/announcements')->name('admin.announcements.')->middleware('can:access-announcement-management')->group(function () {
        Route::get('/', [AnnouncementController::class, 'adminIndex'])->name('index');
        Route::get('/create', [AnnouncementController::class, 'create'])->name('create');
        Route::post('/', [AnnouncementController::class, 'store'])->name('store');
        Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('edit');
        Route::put('/{announcement}', [AnnouncementController::class, 'update'])->name('update');
        Route::post('/{announcement}/transition/{state}', [AnnouncementController::class, 'transition'])->name('transition');
    });
    Route::prefix('/staff/announcements')->name('staff.announcements.')->middleware('can:access-announcement-management')->group(function () {
        Route::get('/', [AnnouncementController::class, 'staffIndex'])->name('index');
    });
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{announcement}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::post('/notifications/{announcement}/read', [NotificationController::class, 'read'])->name('notifications.read');

    Route::prefix('/admin/finance')->name('admin.finance.')->middleware('can:access-finance')->group(function () {
        Route::get('/', [FinanceController::class, 'index'])->name('index');
        Route::post('/fee-structures', [FinanceController::class, 'storeStructure'])->middleware('can:manage-fee-structures')->name('structures.store');
        Route::post('/fee-structures/{feeStructure}/transition/{state}', [FinanceController::class, 'transitionStructure'])->name('structures.transition');
        Route::post('/invoices', [FinanceController::class, 'issueInvoice'])->middleware('can:issue-invoices')->name('invoices.store');
        Route::post('/invoices/{feeInvoice}/adjustments', [FinanceController::class, 'requestAdjustment'])->middleware('can:manage-financial-adjustments')->name('adjustments.store');
        Route::post('/adjustments/{financialAdjustment}/approve', [FinanceController::class, 'approveAdjustment'])->middleware('can:manage-financial-adjustments')->name('adjustments.approve');
        Route::post('/adjustments/{financialAdjustment}/reverse', [FinanceController::class, 'reverseAdjustment'])->middleware('can:manage-financial-adjustments')->name('adjustments.reverse');
        Route::post('/payments', [FinanceController::class, 'recordPayment'])->middleware('can:record-payments')->name('payments.store');
        Route::post('/payments/{feePayment}/decision/{state}', [FinanceController::class, 'decidePayment'])->middleware('can:verify-payments')->name('payments.decision');
        Route::post('/payments/{feePayment}/post', [FinanceController::class, 'postPayment'])->middleware('can:verify-payments')->name('payments.post');
        Route::post('/payments/{feePayment}/reverse', [FinanceController::class, 'reversePayment'])->middleware('can:verify-payments')->name('payments.reverse');
        Route::post('/payments/{feePayment}/allocations', [FinanceController::class, 'allocatePayment'])->middleware('can:verify-payments')->name('payments.allocations.store');
    });
    Route::prefix('/admin/timetables')->name('admin.timetables.')->middleware('can:access-timetable-management')->group(function () {
        Route::get('/', [TimetableController::class, 'index'])->name('index');
        Route::post('/terms', [TimetableController::class, 'storeTerm'])->middleware('can:manage-timetables')->name('terms.store');
        Route::post('/blocks', [TimetableController::class, 'storeBlock'])->middleware('can:manage-timetables')->name('blocks.store');
        Route::post('/', [TimetableController::class, 'store'])->middleware('can:manage-timetables')->name('store');
        Route::get('/{timetable}', [TimetableController::class, 'show'])->name('show');
        Route::post('/{timetable}/entries', [TimetableController::class, 'addEntry'])->middleware('can:manage-timetables')->name('entries.store');
        Route::post('/{timetable}/transition/{state}', [TimetableController::class, 'transition'])->name('transition');
    });

    Route::get('/admissions/account', ApplicantAccountController::class)
        ->name('admissions.account');
    Route::get('/admissions/interest', [AdmissionsInterestController::class, 'show'])
        ->name('admissions.interest.show');
    Route::post('/admissions/interest/draft', [AdmissionsInterestController::class, 'saveDraft'])
        ->name('admissions.interest.draft');
    Route::post('/admissions/interest/submit', [AdmissionsInterestController::class, 'submit'])
        ->name('admissions.interest.submit');

    Route::get('/staff/student-activations', [StudentActivationAdministrationController::class, 'index'])
        ->name('staff.student-activations.index');
    Route::post('/staff/student-activations', [StudentActivationAdministrationController::class, 'store'])
        ->name('staff.student-activations.store');

    Route::prefix('/staff/guardians')
        ->name('staff.guardians.')
        ->middleware('can:provision-guardian-accounts')
        ->group(function () {
            Route::get('/', [GuardianAdministrationController::class, 'index'])->name('index');
            Route::post('/', [GuardianAdministrationController::class, 'store'])->name('store');
            Route::delete('/links/{guardianStudentLink}', [GuardianAdministrationController::class, 'revokeLink'])
                ->name('links.revoke');
        });

    Route::get('/staff/teachers', [TeacherAdministrationController::class, 'index'])
        ->middleware('can:access-teacher-administration')
        ->name('staff.teachers.index');
    Route::post('/staff/teachers', [TeacherAdministrationController::class, 'store'])
        ->middleware('can:provision-teacher-accounts')
        ->name('staff.teachers.store');
    Route::post('/staff/teaching-assignments', [TeachingAssignmentController::class, 'store'])
        ->middleware('can:manage-teaching-assignments')
        ->name('staff.teaching-assignments.store');
    Route::put('/staff/teaching-assignments/{teachingAssignment}', [TeachingAssignmentController::class, 'correct'])
        ->middleware('can:manage-teaching-assignments')
        ->name('staff.teaching-assignments.correct');
    Route::delete('/staff/teaching-assignments/{teachingAssignment}', [TeachingAssignmentController::class, 'revoke'])
        ->middleware('can:manage-teaching-assignments')
        ->name('staff.teaching-assignments.revoke');

    Route::prefix('/staff/academics')
        ->name('staff.academics.')
        ->middleware('can:manage-academic-enrollment')
        ->group(function () {
            Route::get('/', [AcademicManagementController::class, 'index'])->name('index');
            Route::post('/sessions', [AcademicManagementController::class, 'storeSession'])->name('sessions.store');
            Route::put('/sessions/{academicSession}/current', [AcademicManagementController::class, 'setCurrentSession'])
                ->name('sessions.current');
            Route::post('/grades', [AcademicManagementController::class, 'storeGrade'])->name('grades.store');
            Route::post('/subjects', [AcademicManagementController::class, 'storeSubject'])->name('subjects.store');
            Route::post('/offerings', [AcademicManagementController::class, 'storeOffering'])->name('offerings.store');
            Route::post('/enrollments', [AcademicManagementController::class, 'storeEnrollment'])->name('enrollments.store');
            Route::put('/enrollments/{studentEnrollment}', [AcademicManagementController::class, 'correctEnrollment'])
                ->name('enrollments.correct');
        });

    Route::get('/student', StudentWorkspaceController::class)
        ->name('student.portal');
    Route::get('/student/results', [StudentResultController::class, 'index'])->name('student.results.index');
    Route::get('/student/academics', [StudentAcademicWorkspaceController::class, 'index'])
        ->name('student.academics.index');
    Route::get('/student/timetable', StudentTimetableController::class)->name('student.timetable');
    Route::get('/student/academics/subjects/{offering}', [StudentAcademicWorkspaceController::class, 'subject'])
        ->name('student.academics.subjects.show');
    Route::prefix('/student/lessons')->name('student.lessons.')->group(function () {
        Route::get('/', [StudentLessonController::class, 'index'])->name('index');
        Route::get('/{lesson}', [StudentLessonController::class, 'show'])->name('show');
        Route::post('/{lesson}/open', [StudentLessonController::class, 'open'])->name('open');
        Route::post('/{lesson}/complete', [StudentLessonController::class, 'complete'])->name('complete');
        Route::get('/{lesson}/resources/{resource}/download', [StudentLessonController::class, 'download'])->name('resources.download');
    });
    Route::prefix('/student/assignments')->name('student.assignments.')->group(function () {
        Route::get('/', [StudentAssignmentController::class, 'index'])->name('index');
        Route::get('/{assignment}', [StudentAssignmentController::class, 'show'])->name('show');
        Route::put('/{assignment}/draft', [StudentAssignmentController::class, 'saveDraft'])->name('draft.save');
        Route::post('/{assignment}/attachments', [StudentAssignmentController::class, 'storeAttachment'])->name('attachments.store');
        Route::delete('/{assignment}/attachments/{attachment}', [StudentAssignmentController::class, 'destroyAttachment'])->name('attachments.destroy');
        Route::get('/{assignment}/attachments/{attachment}/download', [StudentAssignmentController::class, 'downloadAttachment'])->name('attachments.download');
        Route::get('/{assignment}/materials/{material}/download', [StudentAssignmentController::class, 'downloadMaterial'])->name('materials.download');
        Route::post('/{assignment}/submit', [StudentAssignmentController::class, 'submit'])->name('submit');
    });
    Route::get('/student/learning-hub', LearningHubController::class)->name('student.learning-hub');
    Route::prefix('/student/quiz-academy')->name('student.quiz-academy.')->group(function () {
        Route::get('/', [QuizAcademyController::class, 'index'])->name('index');
        Route::post('/sessions', [QuizAcademyController::class, 'start'])->name('sessions.start');
        Route::get('/sessions/{attempt}', [QuizAcademyController::class, 'show'])->name('sessions.show');
        Route::post('/sessions/{attempt}/questions/{attemptQuestion}/answer', [QuizAcademyController::class, 'answer'])->name('sessions.answer');
        Route::post('/sessions/{attempt}/questions/{attemptQuestion}/review', [QuizAcademyController::class, 'review'])->name('sessions.review');
        Route::post('/sessions/{attempt}/submit', [QuizAcademyController::class, 'submit'])->name('sessions.submit');
    });
    Route::prefix('/student/library')->name('student.library.')->group(function () {
        Route::get('/', [StudentLibraryController::class, 'index'])->name('index');
        Route::get('/{book:slug}/cover', [StudentLibraryController::class, 'cover'])->name('cover');
        Route::get('/{book:slug}', [StudentLibraryController::class, 'show'])->name('show');
        Route::post('/{book:slug}/progress', [StudentLibraryController::class, 'progress'])->name('progress');
        Route::post('/{book:slug}/bookmarks', [StudentLibraryController::class, 'bookmark'])->name('bookmarks');
        Route::post('/{book:slug}/bookshelf', [StudentLibraryController::class, 'bookshelf'])->name('bookshelf');
    });
    Route::prefix('/student/practice-centre')->name('student.practice.')->group(function () {
        Route::get('/', [PracticeCentreController::class, 'index'])->name('index');
        Route::post('/sessions', [PracticeCentreController::class, 'start'])->name('sessions.start');
        Route::get('/sessions/{attempt}', [PracticeCentreController::class, 'show'])->name('sessions.show');
        Route::post('/sessions/{attempt}/questions/{attemptQuestion}/answer', [PracticeCentreController::class, 'answer'])->name('sessions.answer');
        Route::post('/sessions/{attempt}/submit', [PracticeCentreController::class, 'submit'])->name('sessions.submit');
    });
    Route::get('/parent', ParentWorkspaceController::class)
        ->name('parent.portal');
    Route::get('/parent/fees', [ParentFinanceController::class, 'index'])->name('parent.fees.index');
    Route::get('/parent/fees/receipts/{feeReceipt}', [ParentFinanceController::class, 'receipt'])->name('parent.fees.receipt');
    Route::get('/student/examinations', ExaminationWorkspaceController::class)->name('student.examinations.index');
    Route::post('/student/examinations/{schedule}/start', [ExaminationAttemptController::class, 'start'])->name('student.examinations.start');
    Route::get('/student/examinations/attempts/{attempt}', [ExaminationAttemptController::class, 'show'])->name('student.examinations.attempts.show');
    Route::put('/student/examinations/attempts/{attempt}/answers/{questionIndex}', [ExaminationAttemptController::class, 'saveAnswer'])->whereNumber('questionIndex')->name('student.examinations.answers.save');
    Route::put('/student/examinations/attempts/{attempt}/heartbeat', [ExaminationAttemptController::class, 'heartbeat'])->middleware('throttle:30,1')->name('student.examinations.heartbeat');
    Route::post('/student/examinations/attempts/{attempt}/offline/prepare', [ExaminationAttemptController::class, 'prepareOffline'])->name('student.examinations.offline.prepare');
    Route::post('/student/examinations/attempts/{attempt}/offline/synchronize', [ExaminationAttemptController::class, 'synchronizeOffline'])->middleware('throttle:60,1')->name('student.examinations.offline.synchronize');
    Route::put('/student/examinations/attempts/{attempt}/review/{questionIndex}', [ExaminationAttemptController::class, 'markForReview'])->whereNumber('questionIndex')->name('student.examinations.review.save');
    Route::post('/student/examinations/attempts/{attempt}/reports/{questionIndex}', [ExaminationAttemptController::class, 'reportProblem'])->whereNumber('questionIndex')->name('student.examinations.reports.store');
    Route::post('/student/examinations/attempts/{attempt}/submit', [ExaminationAttemptController::class, 'submit'])->name('student.examinations.submit');
    Route::get('/teacher', TeacherWorkspaceController::class)
        ->name('teacher.portal');
    Route::get('/staff/timetable', StaffTimetableController::class)->name('staff.timetable');
    Route::prefix('/teacher/assignments')->name('teacher.assignments.')->group(function () {
        Route::get('/', [TeacherAssignmentController::class, 'index'])->name('index');
        Route::post('/', [TeacherAssignmentController::class, 'store'])->name('store');
        Route::get('/{assignment}', [TeacherAssignmentController::class, 'show'])->name('show');
        Route::put('/{assignment}', [TeacherAssignmentController::class, 'update'])->name('update');
        Route::post('/{assignment}/publish', [TeacherAssignmentController::class, 'publish'])->name('publish');
        Route::post('/{assignment}/materials', [TeacherAssignmentController::class, 'storeMaterial'])->name('materials.store');
        Route::delete('/{assignment}/materials/{material}', [TeacherAssignmentController::class, 'destroyMaterial'])->name('materials.destroy');
        Route::get('/{assignment}/materials/{material}/download', [TeacherAssignmentController::class, 'downloadMaterial'])->name('materials.download');
        Route::get('/{assignment}/submissions/{submission}', [TeacherAssignmentController::class, 'submission'])->name('submissions.show');
        Route::put('/{assignment}/submissions/{submission}/review', [TeacherAssignmentController::class, 'review'])->name('submissions.review');
        Route::post('/{assignment}/submissions/{submission}/release', [TeacherAssignmentController::class, 'release'])->name('submissions.release');
        Route::get('/{assignment}/submissions/{submission}/attachments/{attachment}/download', [TeacherAssignmentController::class, 'downloadSubmissionAttachment'])->name('submissions.attachments.download');
    });
    Route::prefix('/teacher/examinations')->name('teacher.examinations.')->group(function () {
        Route::get('/', [ExaminationController::class, 'index'])->name('index');
        Route::post('/', [ExaminationController::class, 'store'])->name('store');
        Route::get('/scripts', [ExaminationScriptController::class, 'index'])->name('scripts.index');
        Route::get('/scripts/{attempt}', [ExaminationScriptController::class, 'show'])->name('scripts.show');
        Route::put('/scripts/{attempt}/paper-theory', [ExaminationScriptController::class, 'savePaperTheory'])->name('scripts.paper-theory.save');
        Route::post('/scripts/{attempt}/paper-theory/finalize', [ExaminationScriptController::class, 'finalizePaperTheory'])->name('scripts.paper-theory.finalize');
        Route::put('/scripts/{attempt}/theory/{questionIndex}', [ExaminationScriptController::class, 'saveTheory'])->whereNumber('questionIndex')->name('scripts.theory.save');
        Route::post('/scripts/{attempt}/theory/{questionIndex}/finalize', [ExaminationScriptController::class, 'finalizeTheory'])->whereNumber('questionIndex')->name('scripts.theory.finalize');
        Route::get('/{examination}/paper-theory', [ExaminationController::class, 'paperTheory'])->name('paper-theory');
        Route::get('/{examination}/edit', [ExaminationController::class, 'edit'])->name('edit');
        Route::put('/{examination}', [ExaminationController::class, 'update'])->name('update');
        Route::post('/{examination}/questions', [ExaminationController::class, 'storeQuestion'])->name('questions.store');
        Route::put('/{examination}/questions/{question}', [ExaminationController::class, 'updateQuestion'])->name('questions.update');
        Route::delete('/{examination}/questions/{question}', [ExaminationController::class, 'destroyQuestion'])->name('questions.destroy');
        Route::put('/{examination}/question-order', [ExaminationController::class, 'reorder'])->name('questions.reorder');
        Route::post('/{examination}/imports', [ExaminationImportController::class, 'store'])->name('imports.store');
        Route::post('/{examination}/imports/{importJob}/confirm', [ExaminationImportController::class, 'confirm'])->name('imports.confirm');
        Route::post('/{examination}/validate', [ExaminationController::class, 'validateDraft'])->name('validate');
        Route::post('/{examination}/submit', [ExaminationController::class, 'submit'])->name('submit');
    });
    Route::get('/teacher/attendance', [StaffAttendanceController::class, 'index'])->name('teacher.attendance.index');
    Route::post('/teacher/attendance/challenge', [StaffAttendanceController::class, 'challenge'])->name('teacher.attendance.challenge');
    Route::post('/teacher/attendance/check-in', [StaffAttendanceController::class, 'checkIn'])->name('teacher.attendance.check-in');

    Route::prefix('/staff/attendance')->name('staff.attendance.')->middleware('can:manage-staff-attendance')->group(function () {
        Route::get('/', [AttendanceAdministrationController::class, 'index'])->name('index');
        Route::post('/reporting-points', [AttendanceAdministrationController::class, 'storePoint'])->name('points.store');
        Route::put('/reporting-points/{point}/activate', [AttendanceAdministrationController::class, 'activatePoint'])->name('points.activate');
        Route::post('/verifiers', [AttendanceAdministrationController::class, 'storeVerifier'])->name('verifiers.store');
        Route::post('/workdays', [AttendanceAdministrationController::class, 'storeWorkday'])->name('workdays.store');
        Route::post('/exceptions', [AttendanceAdministrationController::class, 'storeException'])->name('exceptions.store');
        Route::put('/records/{record}/corrections', [AttendanceAdministrationController::class, 'correct'])->name('records.correct');
    });

    Route::prefix('/staff/examinations')->name('staff.examinations.')->middleware('can:approve-examinations')->group(function () {
        Route::get('/', [ExaminationApprovalController::class, 'index'])->name('index');
        Route::post('/{examination}/decision', [ExaminationApprovalController::class, 'decide'])->name('decision');
        Route::post('/{examination}/schedule', [ExaminationApprovalController::class, 'schedule'])->name('schedule');
    });

    Route::prefix('/staff/website')->name('staff.website.')->middleware('can:manage-website-content')->group(function () {
        Route::get('/', [WebsiteContentController::class, 'index'])->name('index');
        Route::get('/create', [WebsiteContentController::class, 'create'])->name('create');
        Route::post('/categories', [WebsiteContentController::class, 'storeCategory'])->name('categories.store');
        Route::post('/entries', [WebsiteContentController::class, 'store'])->name('store');
        Route::get('/entries/{content}/edit', [WebsiteContentController::class, 'edit'])->name('edit');
        Route::put('/entries/{content}', [WebsiteContentController::class, 'update'])->name('update');
        Route::get('/entries/{content}/preview', [WebsiteContentController::class, 'preview'])->name('preview');
        Route::post('/entries/{content}/publish', [WebsiteContentController::class, 'publish'])->name('publish');
        Route::post('/entries/{content}/unpublish', [WebsiteContentController::class, 'unpublish'])->name('unpublish');
        Route::post('/entries/{content}/archive', [WebsiteContentController::class, 'archive'])->name('archive');
        Route::post('/entries/{content}/media', [WebsiteContentController::class, 'storeMedia'])->name('media.store');
        Route::get('/media/{media}', [WebsiteContentController::class, 'showMedia'])->name('media.show');
        Route::delete('/entries/{content}/media/{media}', [WebsiteContentController::class, 'destroyMedia'])->name('media.destroy');
    });
    Route::prefix('/staff/library')->name('staff.library.')->middleware('can:manage-learning-library')->group(function () {
        Route::get('/', [StaffLibraryController::class, 'index'])->name('index');
        Route::get('/create', [StaffLibraryController::class, 'create'])->name('create');
        Route::post('/', [StaffLibraryController::class, 'store'])->name('store');
        Route::get('/{book}/edit', [StaffLibraryController::class, 'edit'])->name('edit');
        Route::put('/{book}', [StaffLibraryController::class, 'update'])->name('update');
        Route::post('/{book}/cover', [StaffLibraryController::class, 'cover'])->name('cover');
        Route::post('/{book}/chapters', [StaffLibraryController::class, 'storeChapter'])->name('chapters.store');
        Route::put('/{book}/chapters/{chapter}', [StaffLibraryController::class, 'updateChapter'])->name('chapters.update');
        Route::delete('/{book}/chapters/{chapter}', [StaffLibraryController::class, 'destroyChapter'])->name('chapters.destroy');
        Route::post('/{book}/submit-review', [StaffLibraryController::class, 'submitReview'])->name('submit-review');
        Route::post('/{book}/publish', [StaffLibraryController::class, 'publish'])->name('publish');
        Route::post('/{book}/archive', [StaffLibraryController::class, 'archive'])->name('archive');
        Route::get('/{book}/preview', [StaffLibraryController::class, 'preview'])->name('preview');
    });
    Route::prefix('/staff/lessons')->name('staff.lessons.')->middleware('can:access-staff-portal')->group(function () {
        Route::get('/', [LessonController::class, 'index'])->name('index');
        Route::get('/create', [LessonController::class, 'create'])->name('create');
        Route::post('/', [LessonController::class, 'store'])->name('store');
        Route::get('/{lesson}', [LessonController::class, 'show'])->name('show');
        Route::put('/{lesson}', [LessonController::class, 'update'])->name('update');
        Route::post('/{lesson}/submit', [LessonController::class, 'submit'])->name('submit');
        Route::post('/{lesson}/review', [LessonController::class, 'startReview'])->middleware('can:review-lessons')->name('review.start');
        Route::post('/{lesson}/return', [LessonController::class, 'returnForCorrection'])->middleware('can:review-lessons')->name('return');
        Route::post('/{lesson}/approve', [LessonController::class, 'approve'])->middleware('can:review-lessons')->name('approve');
        Route::post('/{lesson}/publish', [LessonController::class, 'publish'])->middleware('can:publish-lessons')->name('publish');
        Route::post('/{lesson}/archive', [LessonController::class, 'archive'])->middleware('can:publish-lessons')->name('archive');
        Route::post('/{lesson}/resources', [LessonController::class, 'resource'])->name('resources.store');
        Route::delete('/{lesson}/resources/{resource}', [LessonController::class, 'destroyResource'])->name('resources.destroy');
        Route::get('/{lesson}/resources/{resource}/download', [LessonController::class, 'download'])->name('resources.download');
    });
    Route::prefix('/staff/practice-questions')->name('staff.practice.')->middleware('can:access-practice-questions')->group(function () {
        Route::get('/', [PracticeQuestionController::class, 'index'])->name('index');
        Route::get('/create', [PracticeQuestionController::class, 'create'])->name('create');
        Route::post('/', [PracticeQuestionController::class, 'store'])->name('store');
        Route::get('/{question}/edit', [PracticeQuestionController::class, 'edit'])->name('edit');
        Route::put('/{question}', [PracticeQuestionController::class, 'update'])->name('update');
        Route::post('/{question}/submit-review', [PracticeQuestionController::class, 'submitReview'])->name('submit-review');
        Route::get('/{question}/preview', [PracticeQuestionController::class, 'preview'])->name('preview');
    });
    Route::prefix('/staff/practice-questions')->name('staff.practice.')->middleware('can:publish-practice-questions')->group(function () {
        Route::post('/{question}/publish', [PracticeQuestionController::class, 'publish'])->name('publish');
        Route::post('/{question}/archive', [PracticeQuestionController::class, 'archive'])->name('archive');
    });
});

require __DIR__.'/settings.php';
