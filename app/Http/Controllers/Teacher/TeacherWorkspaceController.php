<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\StudentEnrollment;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

final class TeacherWorkspaceController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $teacher = TeacherRecord::query()
            ->where('user_id', $request->user()->id)
            ->whereNotNull('activated_at')
            ->whereNull('deactivated_at')
            ->first();

        if ($teacher === null) {
            abort(403, 'This workspace requires an active school-authorized teacher account.');
        }

        Gate::authorize('view', $teacher);

        $currentSession = AcademicSession::query()->where('current_marker', 1)->first();
        $assignments = $currentSession === null
            ? collect()
            : TeachingAssignment::query()
                ->with([
                    'academicOffering.academicSession:id,name,current_marker',
                    'academicOffering.schoolGrade:id,name,code',
                    'academicOffering.subject:id,name,code',
                ])
                ->where('teacher_record_id', $teacher->id)
                ->where('current_marker', 1)
                ->where('status', TeachingAssignment::STATUS_ASSIGNED)
                ->whereHas('academicOffering', fn ($query) => $query->where('academic_session_id', $currentSession->id))
                ->get();

        $assignmentSummaries = $assignments->map(fn (TeachingAssignment $assignment): array => [
            'id' => $assignment->id,
            'offering_id' => $assignment->academic_offering_id,
            'subject' => [
                'id' => $assignment->academicOffering->subject->id,
                'name' => $assignment->academicOffering->subject->name,
                'code' => $assignment->academicOffering->subject->code,
            ],
            'grade' => [
                'id' => $assignment->academicOffering->schoolGrade->id,
                'name' => $assignment->academicOffering->schoolGrade->name,
                'code' => $assignment->academicOffering->schoolGrade->code,
            ],
            'session' => [
                'id' => $assignment->academicOffering->academicSession->id,
                'name' => $assignment->academicOffering->academicSession->name,
            ],
        ])->values();

        $classes = $this->classesFor($assignments);

        return Inertia::render('teacher/Dashboard', [
            'status' => $request->session()->get('status'),
            'teacher' => [
                'first_name' => $teacher->first_name,
                'last_name' => $teacher->last_name,
                'full_name' => trim($teacher->first_name.' '.$teacher->last_name),
                'email' => $teacher->email,
            ],
            'current_session' => $currentSession === null ? null : [
                'id' => $currentSession->id,
                'name' => $currentSession->name,
            ],
            'assignments' => $assignmentSummaries,
            'classes' => $classes,
        ]);
    }

    /**
     * @param  Collection<int, TeachingAssignment>  $assignments
     * @return list<array{
     *     key: string,
     *     grade: array{id: int, name: string, code: string|null},
     *     session: array{id: int, name: string},
     *     subjects: list<array{id: int, name: string, code: string|null}>,
     *     students: list<array{id: int, name: string, registration_number: string|null}>
     * }>
     */
    private function classesFor(Collection $assignments): array
    {
        return array_values($assignments
            ->groupBy(fn (TeachingAssignment $assignment): string => $assignment->academicOffering->academic_session_id.':'.$assignment->academicOffering->school_grade_id)
            ->map(function (Collection $gradeAssignments): array {
                /** @var TeachingAssignment $first */
                $first = $gradeAssignments->first();
                $offering = $first->academicOffering;
                $students = StudentEnrollment::query()
                    ->with('studentRecord:id,first_name,last_name,registration_number')
                    ->where('academic_session_id', $offering->academic_session_id)
                    ->where('school_grade_id', $offering->school_grade_id)
                    ->where('current_marker', 1)
                    ->where('status', StudentEnrollment::STATUS_ENROLLED)
                    ->get()
                    ->sortBy(fn (StudentEnrollment $enrollment): string => $enrollment->studentRecord->last_name.' '.$enrollment->studentRecord->first_name)
                    ->values()
                    ->map(fn (StudentEnrollment $enrollment): array => [
                        'id' => $enrollment->studentRecord->id,
                        'name' => trim($enrollment->studentRecord->first_name.' '.$enrollment->studentRecord->last_name),
                        'registration_number' => $enrollment->studentRecord->registration_number,
                    ]);

                return [
                    'key' => $offering->academic_session_id.':'.$offering->school_grade_id,
                    'grade' => [
                        'id' => $offering->schoolGrade->id,
                        'name' => $offering->schoolGrade->name,
                        'code' => $offering->schoolGrade->code,
                    ],
                    'session' => [
                        'id' => $offering->academicSession->id,
                        'name' => $offering->academicSession->name,
                    ],
                    'subjects' => array_values($gradeAssignments
                        ->map(fn (TeachingAssignment $assignment): array => [
                            'id' => $assignment->academicOffering->subject->id,
                            'name' => $assignment->academicOffering->subject->name,
                            'code' => $assignment->academicOffering->subject->code,
                        ])
                        ->unique('id')
                        ->values()
                        ->all()),
                    'students' => array_values($students->all()),
                ];
            })
            ->values()
            ->all());
    }
}
