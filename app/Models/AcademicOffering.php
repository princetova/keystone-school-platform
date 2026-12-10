<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $academic_session_id
 * @property int $school_grade_id
 * @property int $subject_id
 * @property-read AcademicSession $academicSession
 * @property-read SchoolGrade $schoolGrade
 * @property-read Subject $subject
 */
class AcademicOffering extends Model
{
    protected $fillable = [
        'academic_session_id',
        'school_grade_id',
        'subject_id',
        'created_by_user_id',
    ];

    /** @return BelongsTo<AcademicSession, $this> */
    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    /** @return BelongsTo<SchoolGrade, $this> */
    public function schoolGrade(): BelongsTo
    {
        return $this->belongsTo(SchoolGrade::class);
    }

    /** @return BelongsTo<Subject, $this> */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /** @return HasMany<TeachingAssignment, $this> */
    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(TeachingAssignment::class);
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
}
