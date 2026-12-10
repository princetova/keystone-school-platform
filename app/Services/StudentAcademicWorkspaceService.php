<?php

namespace App\Services;

use App\Models\AcademicOffering;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

final class StudentAcademicWorkspaceService
{
    /**
     * @return array{record: StudentRecord, enrollment: StudentEnrollment|null}
     */
    public function resolve(User $user): array
    {
        $record = StudentRecord::query()
            ->select([
                'id',
                'user_id',
                'first_name',
                'last_name',
                'registration_number',
                'admission_section',
                'admission_year',
            ])
            ->where('user_id', $user->id)
            ->first();

        if (
            $record === null
            || $record->first_name === null
            || $record->last_name === null
            || $record->registration_number === null
            || $record->admission_section === null
            || $record->admission_year === null
        ) {
            abort(403, 'This workspace requires an activated student account.');
        }

        Gate::forUser($user)->authorize('view', $record);

        $enrollment = StudentEnrollment::query()
            ->with(['academicSession:id,name,starts_on,ends_on', 'schoolGrade:id,name,code'])
            ->where('student_record_id', $record->id)
            ->where('status', StudentEnrollment::STATUS_ENROLLED)
            ->where('current_marker', 1)
            ->whereHas('academicSession', fn ($query) => $query->where('current_marker', 1))
            ->first();

        return ['record' => $record, 'enrollment' => $enrollment];
    }

    /**
     * @return EloquentCollection<int, AcademicOffering>
     */
    public function offerings(?StudentEnrollment $enrollment): EloquentCollection
    {
        if ($enrollment === null) {
            return new EloquentCollection;
        }

        return AcademicOffering::query()
            ->with([
                'subject:id,name,code,is_active',
                'teachingAssignments' => fn ($query) => $query
                    ->where('status', TeachingAssignment::STATUS_ASSIGNED)
                    ->where('current_marker', 1)
                    ->whereHas('teacherRecord', fn ($teacher) => $teacher->whereNull('deactivated_at'))
                    ->with('teacherRecord:id,first_name,last_name,deactivated_at'),
            ])
            ->where('academic_session_id', $enrollment->academic_session_id)
            ->where('school_grade_id', $enrollment->school_grade_id)
            ->whereHas('subject', fn ($query) => $query->where('is_active', true))
            ->get()
            ->sortBy(fn (AcademicOffering $offering): string => $offering->subject->name)
            ->values();
    }

    /**
     * @param  EloquentCollection<int, AcademicOffering>  $offerings
     * @return Collection<int, array{offering_id: int, subject_id: int, name: string, code: string|null, teachers: array<int, array{id: int, name: string}>}>
     */
    public function subjectSummaries(EloquentCollection $offerings): Collection
    {
        return $offerings->map(fn (AcademicOffering $offering): array => [
            'offering_id' => $offering->id,
            'subject_id' => $offering->subject->id,
            'name' => $offering->subject->name,
            'code' => $offering->subject->code,
            'teachers' => $offering->teachingAssignments
                ->map(fn (TeachingAssignment $assignment): array => [
                    'id' => $assignment->teacherRecord->id,
                    'name' => trim($assignment->teacherRecord->first_name.' '.$assignment->teacherRecord->last_name),
                ])
                ->values()
                ->all(),
        ]);
    }

    /** @return array{first_name: string, last_name: string, full_name: string, registration_number: string, admission_section: string, admission_year: int} */
    public function identity(StudentRecord $record): array
    {
        return [
            'first_name' => (string) $record->first_name,
            'last_name' => (string) $record->last_name,
            'full_name' => trim($record->first_name.' '.$record->last_name),
            'registration_number' => (string) $record->registration_number,
            'admission_section' => (string) $record->admission_section,
            'admission_year' => (int) $record->admission_year,
        ];
    }

    /** @return array{grade: array{status: string, label: string|null}, session: array{status: string, label: string|null}} */
    public function academicContext(?StudentEnrollment $enrollment): array
    {
        return [
            'grade' => [
                'status' => $enrollment === null ? 'not_assigned' : 'verified',
                'label' => $enrollment?->schoolGrade->name,
            ],
            'session' => [
                'status' => $enrollment === null ? 'not_available' : 'verified',
                'label' => $enrollment?->academicSession->name,
            ],
        ];
    }

    /**
     * @return Collection<int, array{id: int, session: string, grade: string, status: string, is_current: bool, effective_on: string|null, ended_at: string|null}>
     */
    public function enrollmentHistory(StudentRecord $record): Collection
    {
        return StudentEnrollment::query()
            ->with(['academicSession:id,name,starts_on,current_marker', 'schoolGrade:id,name'])
            ->where('student_record_id', $record->id)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (StudentEnrollment $enrollment): array => [
                'id' => $enrollment->id,
                'session' => $enrollment->academicSession->name,
                'grade' => $enrollment->schoolGrade->name,
                'status' => $enrollment->status,
                'is_current' => $enrollment->current_marker === 1
                    && $enrollment->academicSession->current_marker === 1,
                'effective_on' => $enrollment->effective_on?->toDateString(),
                'ended_at' => $enrollment->ended_at?->toIso8601String(),
            ]);
    }
}
