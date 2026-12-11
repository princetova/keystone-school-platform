<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\Lesson;
use App\Models\LessonVersion;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array<string, mixed> */
function g1Context(): array
{
    $admin = User::factory()->create(['email_verified_at' => now(), 'can_review_lessons' => true, 'can_publish_lessons' => true]);
    $teacherUser = User::factory()->create(['email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create(['user_id' => $teacherUser->id, 'first_name' => 'Amina', 'last_name' => 'Cole', 'email' => $teacherUser->email, 'verified_by_user_id' => $admin->id, 'verified_at' => now(), 'activated_at' => now()]);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $admin->id, 'updated_by_user_id' => $admin->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Junior Secondary One', 'code' => 'JSS1', 'sort_order' => 1, 'created_by_user_id' => $admin->id]);
    $subject = Subject::query()->create(['name' => 'English Language', 'code' => 'ENG', 'is_active' => true, 'created_by_user_id' => $admin->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $admin->id]);
    $scope = TeachingAssignment::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'status' => TeachingAssignment::STATUS_ASSIGNED, 'current_marker' => 1, 'assigned_at' => now(), 'created_by_user_id' => $admin->id]);
    $studentUser = User::factory()->create(['email_verified_at' => now()]);
    $student = StudentRecord::query()->create(['student_reference' => 'KS/KJ/26/0001', 'registration_number' => 'KS/KJ/26/0001', 'admission_section' => 'junior', 'admission_year' => 2026, 'registration_sequence' => 1, 'parent_registered_phone' => '08012345678', 'first_name' => 'Maya', 'last_name' => 'Cole', 'name' => 'Maya Cole', 'email' => $studentUser->email, 'verified_at' => now(), 'verified_by_user_id' => $admin->id, 'user_id' => $studentUser->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $student->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'effective_on' => now()->toDateString(), 'created_by_user_id' => $admin->id]);
    $outsider = User::factory()->create(['email_verified_at' => now()]);

    return compact('admin', 'teacherUser', 'teacher', 'session', 'grade', 'subject', 'offering', 'scope', 'studentUser', 'student', 'outsider');
}

it('enforces scoped authoring, reviewed publication and student isolation', function () {
    Storage::fake('local');
    $context = g1Context();
    $this->actingAs($context['teacherUser'])->get('/staff/lessons')->assertOk()->assertInertia(fn (Assert $page) => $page->component('staff/lessons/Index'));
    $this->actingAs($context['teacherUser'])->post('/staff/lessons', ['teaching_assignment_id' => $context['scope']->id, 'term' => 'First Term', 'title' => 'Reading for meaning', 'topic' => 'Inference', 'summary' => 'Read closely.'])->assertSessionHasNoErrors();
    $lesson = Lesson::query()->firstOrFail();
    expect($lesson->state)->toBe(Lesson::STATE_DRAFT)->and($lesson->versions()->count())->toBe(1);
    $this->actingAs($context['teacherUser'])->post("/staff/lessons/{$lesson->id}/resources", ['resource' => UploadedFile::fake()->create('guide.pdf', 20, 'application/pdf')])->assertSessionHasNoErrors();
    $this->actingAs($context['teacherUser'])->post("/staff/lessons/{$lesson->id}/submit")->assertSessionHasNoErrors();
    $this->actingAs($context['admin'])->post("/staff/lessons/{$lesson->id}/review")->assertSessionHasNoErrors();
    $this->actingAs($context['admin'])->post("/staff/lessons/{$lesson->id}/approve")->assertSessionHasNoErrors();
    $publisher = User::factory()->create(['email_verified_at' => now(), 'can_publish_lessons' => true]);
    $this->actingAs($publisher)->post("/staff/lessons/{$lesson->id}/publish")->assertSessionHasNoErrors();
    expect($lesson->fresh()->state)->toBe(Lesson::STATE_PUBLISHED)->and($lesson->versions()->where('state', LessonVersion::STATE_PUBLISHED)->exists())->toBeTrue();
    $this->actingAs($context['studentUser'])->get('/student/lessons')->assertInertia(fn (Assert $page) => $page->component('student/Lessons')->has('lessons', 1));
    $this->actingAs($context['studentUser'])->post("/student/lessons/{$lesson->id}/complete")->assertSessionHasNoErrors();
    expect($lesson->progress()->where('student_record_id', $context['student']->id)->value('completed_at'))->not->toBeNull();
    $this->actingAs($context['outsider'])->get("/student/lessons/{$lesson->id}")->assertForbidden();
});

it('does not allow a verified user without a staff capability to enter lesson management', function () {
    $context = g1Context();
    $this->actingAs($context['outsider'])->get('/staff/lessons')->assertForbidden();
});
