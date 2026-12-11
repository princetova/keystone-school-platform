<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\Announcement;
use App\Models\GuardianRecord;
use App\Models\GuardianStudentLink;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array<string, mixed> */
function g3Context(): array
{
    $admin = User::factory()->create(['email_verified_at' => now(), 'can_access_administrative_portal' => true, 'can_manage_announcements' => true, 'can_review_announcements' => true, 'can_publish_announcements' => true]);
    $session = AcademicSession::query()->create(['name' => '2028/2029', 'current_marker' => 1, 'created_by_user_id' => $admin->id, 'updated_by_user_id' => $admin->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Announcement Grade', 'code' => 'AN1', 'sort_order' => 1, 'created_by_user_id' => $admin->id]);
    $subject = Subject::query()->create(['name' => 'Announcement Subject', 'code' => 'ANS', 'created_by_user_id' => $admin->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $admin->id]);
    $teacherUser = User::factory()->create(['email_verified_at' => now(), 'can_author_class_announcements' => true]);
    $teacher = TeacherRecord::query()->create(['user_id' => $teacherUser->id, 'first_name' => 'Class', 'last_name' => 'Teacher', 'email' => $teacherUser->email, 'verified_by_user_id' => $admin->id, 'verified_at' => now(), 'activated_at' => now()]);
    $assignment = TeachingAssignment::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'status' => TeachingAssignment::STATUS_ASSIGNED, 'current_marker' => 1, 'assigned_at' => now(), 'created_by_user_id' => $admin->id]);
    $studentUser = User::factory()->create(['email_verified_at' => now()]);
    $student = StudentRecord::query()->create(['student_reference' => 'KS/KJ/28/0001', 'registration_number' => 'KS/KJ/28/0001', 'admission_section' => 'junior', 'admission_year' => 2028, 'registration_sequence' => 1, 'parent_registered_phone' => '08012345678', 'first_name' => 'Student', 'last_name' => 'Recipient', 'name' => 'Student Recipient', 'email' => $studentUser->email, 'verified_at' => now(), 'verified_by_user_id' => $admin->id, 'user_id' => $studentUser->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $student->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'effective_on' => now()->toDateString(), 'created_by_user_id' => $admin->id]);
    $guardianUser = User::factory()->create(['email_verified_at' => now()]);
    $guardian = GuardianRecord::query()->create(['user_id' => $guardianUser->id, 'first_name' => 'Verified', 'last_name' => 'Guardian', 'email' => $guardianUser->email, 'registered_phone' => '08012345678', 'verified_at' => now(), 'verified_by_user_id' => $admin->id, 'activated_at' => now()]);
    $link = GuardianStudentLink::query()->create(['guardian_record_id' => $guardian->id, 'student_record_id' => $student->id, 'authorized_at' => now(), 'authorized_by_user_id' => $admin->id]);
    $outsider = User::factory()->create(['email_verified_at' => now()]);

    return compact('admin', 'session', 'grade', 'offering', 'teacherUser', 'teacher', 'assignment', 'studentUser', 'student', 'guardianUser', 'guardian', 'link', 'outsider');
}

function g3AnnouncementData(array $overrides = []): array
{
    return array_merge(['title' => 'Important school notice', 'body' => "Please read this verified school update.\nBring your planner.", 'category' => 'General School Information', 'priority' => 'normal', 'audience_type' => Announcement::AUDIENCE_ALL, 'audience_id' => null, 'publish_at' => now()->timezone('Africa/Lagos')->format('Y-m-d\\TH:i'), 'expires_at' => null, 'related_route' => null], $overrides);
}

it('keeps private announcements separate from public news and scopes recipients', function () {
    $context = g3Context();
    $this->actingAs($context['admin'])->post('/admin/announcements', g3AnnouncementData())->assertRedirect();
    $announcement = Announcement::query()->firstOrFail();
    $this->actingAs($context['admin'])->post("/admin/announcements/{$announcement->id}/transition/submitted")->assertSessionHasNoErrors();
    $this->actingAs($context['admin'])->post("/admin/announcements/{$announcement->id}/transition/under_review")->assertSessionHasNoErrors();
    $this->actingAs($context['admin'])->post("/admin/announcements/{$announcement->id}/transition/approved")->assertSessionHasNoErrors();
    $this->actingAs($context['admin'])->post("/admin/announcements/{$announcement->id}/transition/published")->assertSessionHasNoErrors();
    $this->actingAs($context['studentUser'])->get('/notifications')->assertInertia(fn (Assert $page) => $page->component('notifications/Index')->has('notifications', 1)->where('unread_count', 1));
    $this->actingAs($context['guardianUser'])->get("/notifications/{$announcement->id}")->assertInertia(fn (Assert $page) => $page->component('notifications/Show')->where('notification.is_read', false));
    $this->actingAs($context['outsider'])->get("/notifications/{$announcement->id}")->assertNotFound();
});

it('restricts teacher authors to assigned offerings and makes read state private and idempotent', function () {
    $context = g3Context();
    $schoolWide = g3AnnouncementData();
    $this->actingAs($context['teacherUser'])->post('/admin/announcements', $schoolWide)->assertForbidden();
    $this->actingAs($context['teacherUser'])->post('/admin/announcements', g3AnnouncementData(['audience_type' => Announcement::AUDIENCE_OFFERING, 'audience_id' => $context['offering']->id]))->assertRedirect();
    $announcement = Announcement::query()->firstOrFail();
    $this->actingAs($context['teacherUser'])->post("/admin/announcements/{$announcement->id}/transition/submitted")->assertSessionHasNoErrors();
    $this->actingAs($context['admin'])->post("/admin/announcements/{$announcement->id}/transition/under_review")->assertSessionHasNoErrors();
    $this->actingAs($context['admin'])->post("/admin/announcements/{$announcement->id}/transition/approved")->assertSessionHasNoErrors();
    $this->actingAs($context['admin'])->post("/admin/announcements/{$announcement->id}/transition/published")->assertSessionHasNoErrors();
    $this->actingAs($context['studentUser'])->post("/notifications/{$announcement->id}/read")->assertSessionHasNoErrors();
    $this->actingAs($context['studentUser'])->post("/notifications/{$announcement->id}/read")->assertSessionHasNoErrors();
    expect($announcement->reads()->count())->toBe(1);
    $context['link']->update(['revoked_at' => now()]);
    $this->actingAs($context['guardianUser'])->get("/notifications/{$announcement->id}")->assertNotFound();
});

it('does not expose scheduled or expired notices before and after their window', function () {
    $context = g3Context();
    $future = now('Africa/Lagos')->addHour()->format('Y-m-d\\TH:i');
    $this->actingAs($context['admin'])->post('/admin/announcements', g3AnnouncementData(['publish_at' => $future]))->assertRedirect();
    $announcement = Announcement::query()->firstOrFail();
    foreach (['submitted', 'under_review', 'approved', 'published'] as $state) {
        $this->actingAs($context['admin'])->post("/admin/announcements/{$announcement->id}/transition/{$state}")->assertSessionHasNoErrors();
    }
    $this->actingAs($context['studentUser'])->get('/notifications')->assertInertia(fn (Assert $page) => $page->has('notifications', 0));
    $announcement->update(['expires_at' => now()->subMinute(), 'state' => Announcement::STATE_PUBLISHED, 'publish_at' => now()->subHour()]);
    $this->actingAs($context['studentUser'])->get("/notifications/{$announcement->id}")->assertNotFound();
});
