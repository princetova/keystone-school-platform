<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property CarbonInterface|null $email_verified_at
 * @property string $password
 * @property bool $can_issue_student_activations
 * @property bool $can_manage_admission_enquiries
 * @property bool $can_manage_academic_enrollment
 * @property bool $can_provision_teacher_accounts
 * @property bool $can_manage_teaching_assignments
 * @property bool $can_manage_staff_attendance
 * @property bool $can_approve_examinations
 * @property bool $can_manage_website_content
 * @property bool $can_manage_learning_library
 * @property bool $can_manage_practice_questions
 * @property bool $can_publish_practice_questions
 * @property bool $can_provision_guardian_accounts
 * @property bool $can_access_administrative_portal
 * @property bool $can_review_examination_results
 * @property bool $can_approve_examination_results
 * @property bool $can_publish_examination_results
 * @property bool $can_review_lessons
 * @property bool $can_publish_lessons
 * @property bool $can_manage_timetables
 * @property bool $can_review_timetables
 * @property bool $can_publish_timetables
 * @property bool $can_manage_announcements
 * @property bool $can_review_announcements
 * @property bool $can_publish_announcements
 * @property bool $can_author_class_announcements
 * @property bool $can_manage_fee_structures
 * @property bool $can_review_fee_structures
 * @property bool $can_issue_invoices
 * @property bool $can_manage_financial_adjustments
 * @property bool $can_record_payments
 * @property bool $can_verify_payments
 * @property bool $can_view_finance_reports
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property CarbonInterface|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /** @return HasOne<StudentRecord, $this> */
    public function studentRecord(): HasOne
    {
        return $this->hasOne(StudentRecord::class);
    }

    /** @return HasOne<GuardianRecord, $this> */
    public function guardianRecord(): HasOne
    {
        return $this->hasOne(GuardianRecord::class);
    }

    /** @return HasOne<TeacherRecord, $this> */
    public function teacherRecord(): HasOne
    {
        return $this->hasOne(TeacherRecord::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'can_manage_admission_enquiries' => 'boolean',
            'can_issue_student_activations' => 'boolean',
            'can_manage_academic_enrollment' => 'boolean',
            'can_provision_teacher_accounts' => 'boolean',
            'can_manage_teaching_assignments' => 'boolean',
            'can_manage_staff_attendance' => 'boolean',
            'can_approve_examinations' => 'boolean',
            'can_manage_website_content' => 'boolean',
            'can_manage_learning_library' => 'boolean',
            'can_manage_practice_questions' => 'boolean',
            'can_publish_practice_questions' => 'boolean',
            'can_provision_guardian_accounts' => 'boolean',
            'can_access_administrative_portal' => 'boolean',
            'can_review_examination_results' => 'boolean',
            'can_approve_examination_results' => 'boolean',
            'can_publish_examination_results' => 'boolean',
            'can_review_lessons' => 'boolean',
            'can_publish_lessons' => 'boolean',
            'can_manage_timetables' => 'boolean',
            'can_review_timetables' => 'boolean',
            'can_publish_timetables' => 'boolean',
            'can_manage_announcements' => 'boolean',
            'can_review_announcements' => 'boolean',
            'can_publish_announcements' => 'boolean',
            'can_author_class_announcements' => 'boolean',
            'can_manage_fee_structures' => 'boolean',
            'can_review_fee_structures' => 'boolean',
            'can_issue_invoices' => 'boolean',
            'can_manage_financial_adjustments' => 'boolean',
            'can_record_payments' => 'boolean',
            'can_verify_payments' => 'boolean',
            'can_view_finance_reports' => 'boolean',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }
}
