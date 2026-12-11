<?php

namespace App\Services;

use App\Models\AcademicOffering;
use App\Models\SchoolTerm;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\Timetable;
use App\Models\TimetableBlock;
use App\Models\TimetableEntry;
use App\Models\TimetableEvent;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class TimetableService
{
    /** @return array<int, array<string,mixed>> */
    public function adminIndex(?int $sessionId = null, ?int $termId = null, ?int $gradeId = null): array
    {
        return Timetable::query()->with(['academicSession:id,name', 'schoolTerm:id,name', 'schoolGrade:id,name', 'entries'])
            ->when($sessionId, fn (Builder $q) => $q->where('academic_session_id', $sessionId))
            ->when($termId, fn (Builder $q) => $q->where('school_term_id', $termId))
            ->when($gradeId, fn (Builder $q) => $q->where('school_grade_id', $gradeId))
            ->latest('updated_at')->get()->map(fn (Timetable $t): array => [
                'id' => $t->id, 'session' => $t->academicSession->name, 'term' => $t->schoolTerm->name,
                'grade' => $t->schoolGrade->name, 'version' => $t->version_number, 'state' => $t->state,
                'entry_count' => $t->entries->count(), 'published_at' => $t->published_at?->toIso8601String(),
            ])->values()->all();
    }

    /** @return array<string,mixed> */
    public function serialize(Timetable $timetable): array
    {
        $timetable->load(['academicSession:id,name', 'schoolTerm:id,name', 'schoolGrade:id,name', 'entries.block:id,label,day_of_week,starts_at,ends_at,block_type,sequence', 'entries.offering.subject:id,name,code', 'entries.teachingAssignment.teacherRecord:id,first_name,last_name']);

        return [
            'id' => $timetable->id, 'session' => ['id' => $timetable->academicSession->id, 'name' => $timetable->academicSession->name],
            'term' => ['id' => $timetable->schoolTerm->id, 'name' => $timetable->schoolTerm->name],
            'grade' => ['id' => $timetable->schoolGrade->id, 'name' => $timetable->schoolGrade->name],
            'version' => $timetable->version_number, 'state' => $timetable->state, 'review_feedback' => $timetable->review_feedback,
            'entries' => $timetable->entries->sortBy(fn (TimetableEntry $e): string => sprintf('%d-%s', $e->block->day_of_week, $e->block->starts_at))->values()->map(fn (TimetableEntry $e): array => [
                'id' => $e->id, 'day' => $e->block->day_of_week, 'label' => $e->block->label,
                'starts_at' => substr((string) $e->block->starts_at, 0, 5), 'ends_at' => substr((string) $e->block->ends_at, 0, 5),
                'block_type' => $e->block->block_type, 'title' => $e->title,
                'subject' => $e->offering?->subject?->name, 'subject_code' => $e->offering?->subject?->code,
                'teacher_id' => $e->teaching_assignment_id === null ? null : $e->teachingAssignment?->teacher_record_id,
                'teacher' => $e->teachingAssignment?->teacherRecord ? trim($e->teachingAssignment->teacherRecord->first_name.' '.$e->teachingAssignment->teacherRecord->last_name) : null,
            ])->all(),
        ];
    }

    /** @param array<string, mixed> $data */
    public function create(User $actor, array $data): Timetable
    {
        return DB::transaction(function () use ($actor, $data): Timetable {
            /** @var SchoolTerm $term */
            $term = SchoolTerm::query()->with('academicSession')->findOrFail($data['school_term_id']);
            $version = (int) Timetable::query()->where('academic_session_id', $term->academic_session_id)->where('school_term_id', $term->id)->where('school_grade_id', $data['school_grade_id'])->lockForUpdate()->max('version_number') + 1;
            $timetable = Timetable::query()->create([
                'academic_session_id' => $term->academic_session_id, 'school_term_id' => $term->id, 'school_grade_id' => $data['school_grade_id'],
                'version_number' => $version, 'state' => Timetable::DRAFT, 'created_by_user_id' => $actor->id, 'updated_by_user_id' => $actor->id,
            ]);
            $this->event($timetable, $actor, 'created', null, Timetable::DRAFT);

            return $timetable;
        });
    }

    /** @param array<string, mixed> $data */
    public function addEntry(User $actor, Timetable $timetable, array $data): TimetableEntry
    {
        return DB::transaction(function () use ($actor, $timetable, $data): TimetableEntry {
            $timetable = Timetable::query()->lockForUpdate()->findOrFail($timetable->id);
            if (! in_array($timetable->state, [Timetable::DRAFT, Timetable::RETURNED], true)) {
                throw ValidationException::withMessages(['timetable' => 'Only draft or returned timetables can be edited.']);
            }
            $block = TimetableBlock::query()->whereKey($data['timetable_block_id'])->where('school_term_id', $timetable->school_term_id)->where('academic_session_id', $timetable->academic_session_id)->where('is_active', true)->firstOrFail();
            if ($block->block_type !== TimetableBlock::TEACHING) {
                if (! empty($data['academic_offering_id']) || ! empty($data['teaching_assignment_id'])) {
                    throw ValidationException::withMessages(['timetable_block_id' => 'Teaching cannot be placed in a non-teaching block.']);
                }
            } else {
                $offering = AcademicOffering::query()->whereKey($data['academic_offering_id'] ?? 0)->where('academic_session_id', $timetable->academic_session_id)->where('school_grade_id', $timetable->school_grade_id)->first();
                $assignment = TeachingAssignment::query()->whereKey($data['teaching_assignment_id'] ?? 0)->where('academic_offering_id', $offering?->id)->where('status', TeachingAssignment::STATUS_ASSIGNED)->where('current_marker', 1)->first();
                if ($offering === null || $assignment === null) {
                    throw ValidationException::withMessages(['academic_offering_id' => 'The offering and assigned teacher must belong to this grade and session.']);
                }
                $this->assertNoConflicts($timetable, $block, $assignment->teacher_record_id);
            }
            $entry = $timetable->entries()->create(['timetable_block_id' => $block->id, 'academic_offering_id' => $data['academic_offering_id'] ?? null, 'teaching_assignment_id' => $data['teaching_assignment_id'] ?? null, 'title' => $data['title'] ?? null]);
            $timetable->update(['updated_by_user_id' => $actor->id]);
            $this->event($timetable, $actor, 'entry_added', $timetable->state, $timetable->state, ['entry_id' => $entry->id]);

            return $entry;
        });
    }

    public function transition(User $actor, Timetable $timetable, string $to, ?string $feedback = null): Timetable
    {
        return DB::transaction(function () use ($actor, $timetable, $to, $feedback): Timetable {
            $current = Timetable::query()->lockForUpdate()->findOrFail($timetable->id);
            $allowed = match ($to) {
                Timetable::READY_FOR_REVIEW => $current->state === Timetable::DRAFT || $current->state === Timetable::RETURNED,
                Timetable::APPROVED => $current->state === Timetable::READY_FOR_REVIEW,
                Timetable::RETURNED => $current->state === Timetable::READY_FOR_REVIEW,
                Timetable::PUBLISHED => $current->state === Timetable::APPROVED,
                Timetable::ARCHIVED => $current->state === Timetable::PUBLISHED,
                default => false,
            };
            if (! $allowed) {
                throw ValidationException::withMessages(['state' => 'That timetable transition is not available.']);
            }
            if ($to === Timetable::READY_FOR_REVIEW || $to === Timetable::PUBLISHED) {
                $this->validateForPublication($current);
            }
            $from = $current->state;
            $current->fill(['state' => $to, 'review_feedback' => $feedback, 'updated_by_user_id' => $actor->id]);
            if ($to === Timetable::READY_FOR_REVIEW) {
                $current->submitted_at = now();
            }
            if (in_array($to, [Timetable::APPROVED, Timetable::RETURNED], true)) {
                $current->reviewed_at = now();
                $current->reviewed_by_user_id = (int) $actor->id;
            }
            if ($to === Timetable::PUBLISHED) {
                Timetable::query()->where('academic_session_id', $current->academic_session_id)->where('school_term_id', $current->school_term_id)->where('school_grade_id', $current->school_grade_id)->where('state', Timetable::PUBLISHED)->whereKeyNot($current->id)->update(['state' => Timetable::ARCHIVED, 'archived_at' => now()]);
                $current->published_at = now();
                $current->published_by_user_id = (int) $actor->id;
            }
            if ($to === Timetable::ARCHIVED) {
                $current->archived_at = now();
            }
            $current->save();
            $this->event($current, $actor, 'state_changed', $from, $to, $feedback === null ? null : ['feedback' => $feedback]);

            return $current;
        });
    }

    /** @return array<int, array<string,mixed>> */
    public function forStudent(StudentRecord $student): array
    {
        $enrollment = StudentEnrollment::query()->where('student_record_id', $student->id)->where('status', StudentEnrollment::STATUS_ENROLLED)->where('current_marker', 1)->whereHas('academicSession', fn ($q) => $q->where('current_marker', 1))->first();
        if ($enrollment === null) {
            return [];
        }
        $timetable = $this->publishedQuery($enrollment->academic_session_id, $enrollment->school_grade_id)->first();

        return $timetable === null ? [] : $this->serialize($timetable)['entries'];
    }

    /** @return array<int, array<string,mixed>> */
    public function forTeacher(TeacherRecord $teacher): array
    {
        /** @var Collection<int, Timetable> $published */
        $published = $this->publishedQuery(null, null)->whereHas('entries.teachingAssignment', fn ($q) => $q->where('teacher_record_id', $teacher->id)->where('status', TeachingAssignment::STATUS_ASSIGNED)->where('current_marker', 1))->get();

        $entries = [];
        foreach ($published as $timetable) {
            foreach ($this->serialize($timetable)['entries'] as $entry) {
                if ($entry['teacher_id'] === $teacher->id) {
                    $entries[] = $entry;
                }
            }
        }

        return $entries;
    }

    /** @return Builder<Timetable> */
    private function publishedQuery(?int $sessionId, ?int $gradeId): Builder
    {
        return Timetable::query()->with(['academicSession:id,name', 'schoolTerm:id,name', 'schoolGrade:id,name', 'entries.block:id,label,day_of_week,starts_at,ends_at,block_type,sequence', 'entries.offering.subject:id,name,code', 'entries.teachingAssignment.teacherRecord:id,first_name,last_name'])->where('state', Timetable::PUBLISHED)->when($sessionId, fn (Builder $q) => $q->where('academic_session_id', $sessionId))->when($gradeId, fn (Builder $q) => $q->where('school_grade_id', $gradeId))->latest('published_at');
    }

    private function assertNoConflicts(Timetable $timetable, TimetableBlock $block, int $teacherId): void
    {
        $overlap = fn ($q) => $q->whereHas('block', fn ($b) => $b->where('day_of_week', $block->day_of_week)->where('starts_at', '<', $block->ends_at)->where('ends_at', '>', $block->starts_at));
        if ($timetable->entries()->whereHas('block', fn ($q) => $q->where('day_of_week', $block->day_of_week)->where('starts_at', '<', $block->ends_at)->where('ends_at', '>', $block->starts_at))->exists()) {
            throw ValidationException::withMessages(['timetable_block_id' => 'This class already has an overlapping entry.']);
        }
        $teacherConflict = TimetableEntry::query()->where('teaching_assignment_id', '>', 0)->whereHas('teachingAssignment', fn ($q) => $q->where('teacher_record_id', $teacherId)->where('status', TeachingAssignment::STATUS_ASSIGNED))->whereHas('timetable', fn ($q) => $q->where('academic_session_id', $timetable->academic_session_id)->where('school_term_id', $timetable->school_term_id)->whereNotIn('state', [Timetable::ARCHIVED]))->where($overlap)->exists();
        if ($teacherConflict) {
            throw ValidationException::withMessages(['teaching_assignment_id' => 'This teacher is already scheduled during that block.']);
        }
    }

    private function validateForPublication(Timetable $timetable): void
    {
        if (! $timetable->entries()->whereHas('block', fn ($q) => $q->where('block_type', TimetableBlock::TEACHING))->exists()) {
            throw ValidationException::withMessages(['timetable' => 'Add at least one teaching entry before publication.']);
        }
        $timetable->load('entries.block');
        foreach ($timetable->entries as $entry) {
            if ($entry->block->block_type === TimetableBlock::TEACHING && ($entry->academic_offering_id === null || $entry->teaching_assignment_id === null)) {
                throw ValidationException::withMessages(['timetable' => 'Every teaching block needs an offering and assigned teacher.']);
            }
        }
    }

    /** @param array<string, mixed>|null $context */
    private function event(Timetable $timetable, User $actor, string $action, ?string $from, ?string $to, ?array $context = null): void
    {
        TimetableEvent::query()->create(['timetable_id' => $timetable->id, 'actor_user_id' => $actor->id, 'action' => $action, 'from_state' => $from, 'to_state' => $to, 'context' => $context, 'created_at' => now()]);
    }
}
