<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property CarbonInterface $verified_at
 * @property CarbonInterface|null $activated_at
 * @property CarbonInterface|null $deactivated_at
 * @property-read User|null $user
 */
class TeacherRecord extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'verified_by_user_id',
        'verified_at',
        'activated_at',
        'deactivated_at',
    ];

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

    /** @return HasMany<TeacherActivationCredential, $this> */
    public function activationCredentials(): HasMany
    {
        return $this->hasMany(TeacherActivationCredential::class);
    }

    /** @return HasMany<TeacherSecurityEvent, $this> */
    public function securityEvents(): HasMany
    {
        return $this->hasMany(TeacherSecurityEvent::class);
    }

    /** @return HasMany<TeachingAssignment, $this> */
    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(TeachingAssignment::class);
    }

    /** @return HasMany<TeachingAssignmentEvent, $this> */
    public function assignmentEvents(): HasMany
    {
        return $this->hasMany(TeachingAssignmentEvent::class);
    }

    /** @return BelongsToMany<AttendanceWorkday, $this> */
    public function attendanceWorkdays(): BelongsToMany
    {
        return $this->belongsToMany(AttendanceWorkday::class, 'attendance_workday_teachers')->withTimestamps();
    }

    /** @return HasMany<StaffAttendanceRecord, $this> */
    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(StaffAttendanceRecord::class);
    }

    /** @return HasMany<ExaminationDraft, $this> */
    public function examinationDrafts(): HasMany
    {
        return $this->hasMany(ExaminationDraft::class);
    }

    /** @return HasMany<Assignment, $this> */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'verified_at' => 'immutable_datetime',
            'activated_at' => 'immutable_datetime',
            'deactivated_at' => 'immutable_datetime',
        ];
    }
}
