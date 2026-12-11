<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\SchoolGrade;
use App\Models\SchoolTerm;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\Timetable;
use App\Models\TimetableBlock;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array<string, mixed> */
function g2Context(): array
{
    $admin = User::factory()->create(['email_verified_at' => now(), 'can_access_administrative_portal' => true, 'can_manage_timetables' => true, 'can_review_timetables' => true, 'can_publish_timetables' => true]);
    $session = AcademicSession::query()->create(['name' => '2027/2028', 'current_marker' => 1, 'created_by_user_id' => $admin->id, 'updated_by_user_id' => $admin->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Timetable Grade', 'code' => 'TT1', 'sort_order' => 1, 'created_by_user_id' => $admin->id]);
    $subject = Subject::query()->create(['name' => 'Timetable Subject', 'code' => 'TTS', 'created_by_user_id' => $admin->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $admin->id]);
    $teacherUser = User::factory()->create(['email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create(['user_id' => $teacherUser->id, 'first_name' => 'Ada', 'last_name' => 'Teacher', 'email' => $teacherUser->email, 'verified_by_user_id' => $admin->id, 'verified_at' => now(), 'activated_at' => now()]);
    $assignment = TeachingAssignment::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'status' => TeachingAssignment::STATUS_ASSIGNED, 'current_marker' => 1, 'assigned_at' => now(), 'created_by_user_id' => $admin->id]);

    return compact('admin', 'session', 'grade', 'subject', 'offering', 'teacherUser', 'teacher', 'assignment');
}

it('keeps timetable workflow explicit and publishes only validated schedules', function () {
    $context = g2Context();
    $this->actingAs($context['admin'])->post('/admin/timetables/terms', ['academic_session_id' => $context['session']->id, 'name' => 'First Term', 'code' => 'T1', 'starts_on' => '2027-09-01', 'ends_on' => '2027-12-15', 'sequence' => 1])->assertSessionHasNoErrors();
    $term = SchoolTerm::query()->firstOrFail();
    $this->actingAs($context['admin'])->post('/admin/timetables/blocks', ['academic_session_id' => $context['session']->id, 'school_term_id' => $term->id, 'day_of_week' => 1, 'label' => 'Period 1', 'starts_at' => '08:00', 'ends_at' => '08:40', 'block_type' => TimetableBlock::TEACHING, 'sequence' => 1])->assertSessionHasNoErrors();
    $block = TimetableBlock::query()->firstOrFail();
    $this->actingAs($context['admin'])->post('/admin/timetables', ['school_term_id' => $term->id, 'school_grade_id' => $context['grade']->id])->assertSessionHasNoErrors();
    $timetable = Timetable::query()->firstOrFail();
    $this->actingAs($context['admin'])->post("/admin/timetables/{$timetable->id}/entries", ['timetable_block_id' => $block->id, 'academic_offering_id' => $context['offering']->id, 'teaching_assignment_id' => $context['assignment']->id])->assertSessionHasNoErrors();
    $this->actingAs($context['admin'])->post("/admin/timetables/{$timetable->id}/transition/ready_for_review")->assertSessionHasNoErrors();
    $this->actingAs($context['admin'])->post("/admin/timetables/{$timetable->id}/transition/approved")->assertSessionHasNoErrors();
    $this->actingAs($context['admin'])->post("/admin/timetables/{$timetable->id}/transition/published")->assertSessionHasNoErrors();
    expect($timetable->fresh()->state)->toBe(Timetable::PUBLISHED);
    $this->actingAs($context['teacherUser'])->get('/staff/timetable')->assertInertia(fn (Assert $page) => $page->component('teacher/Timetable')->has('entries', 1));
});

it('rejects timetable access without explicit administrative capability', function () {
    $user = User::factory()->create(['email_verified_at' => now(), 'can_access_administrative_portal' => true]);
    $this->actingAs($user)->get('/admin/timetables')->assertForbidden();
});
