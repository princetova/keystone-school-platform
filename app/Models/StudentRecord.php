<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A school-verified student identity record. It does not itself authenticate.
 *
 * @property int $id
 * @property string $student_reference
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $registration_number
 * @property string|null $admission_section
 * @property int|null $admission_year
 * @property int|null $registration_sequence
 * @property string|null $parent_registered_phone
 * @property string $name
 * @property string $email
 * @property CarbonInterface $verified_at
 * @property int|null $verified_by_user_id
 * @property int|null $user_id
 * @property CarbonInterface|null $activated_at
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class StudentRecord extends Model
{
    protected $fillable = [
        'student_reference',
        'first_name',
        'last_name',
        'registration_number',
        'admission_section',
        'admission_year',
        'registration_sequence',
        'parent_registered_phone',
        'name',
        'email',
        'verified_at',
        'verified_by_user_id',
        'user_id',
        'activated_at',
    ];

    protected static function booted(): void
    {
        static::updating(function (StudentRecord $record): void {
            foreach (['registration_number', 'admission_section', 'admission_year', 'registration_sequence'] as $attribute) {
                if ($record->getOriginal($attribute) !== null && $record->isDirty($attribute)) {
                    throw new \LogicException('A school-issued registration identity cannot be changed after issuance.');
                }
            }
        });
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<User, $this> */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_user_id');
    }

    /** @return HasMany<StudentActivationCredential, $this> */
    public function activationCredentials(): HasMany
    {
        return $this->hasMany(StudentActivationCredential::class);
    }

    /** @return HasMany<StudentSecurityEvent, $this> */
    public function securityEvents(): HasMany
    {
        return $this->hasMany(StudentSecurityEvent::class);
    }

    /** @return HasMany<GuardianStudentLink, $this> */
    public function guardianLinks(): HasMany
    {
        return $this->hasMany(GuardianStudentLink::class);
    }

    /** @return HasMany<StudentEnrollment, $this> */
    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    /** @return HasMany<AcademicEnrollmentEvent, $this> */
    public function academicEnrollmentEvents(): HasMany
    {
        return $this->hasMany(AcademicEnrollmentEvent::class);
    }

    /** @return HasMany<AssignmentEligibility, $this> */
    public function assignmentEligibilities(): HasMany
    {
        return $this->hasMany(AssignmentEligibility::class);
    }

    /** @return HasMany<AssignmentSubmission, $this> */
    public function assignmentSubmissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    /** @return HasMany<LibraryReadingProgress, $this> */
    public function libraryProgress(): HasMany
    {
        return $this->hasMany(LibraryReadingProgress::class);
    }

    /** @return HasMany<LibraryBookmark, $this> */
    public function libraryBookmarks(): HasMany
    {
        return $this->hasMany(LibraryBookmark::class);
    }

    /** @return HasMany<LibraryBookshelf, $this> */
    public function libraryBookshelf(): HasMany
    {
        return $this->hasMany(LibraryBookshelf::class);
    }

    /** @return HasMany<PracticeAttempt, $this> */
    public function practiceAttempts(): HasMany
    {
        return $this->hasMany(PracticeAttempt::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'admission_year' => 'integer',
            'registration_sequence' => 'integer',
            'verified_at' => 'immutable_datetime',
            'activated_at' => 'immutable_datetime',
        ];
    }
}
