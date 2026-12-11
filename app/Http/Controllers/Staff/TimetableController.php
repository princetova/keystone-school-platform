<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\SchoolGrade;
use App\Models\SchoolTerm;
use App\Models\TeacherRecord;
use App\Models\Timetable;
use App\Models\TimetableBlock;
use App\Services\TimetableService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

final class TimetableController extends Controller
{
    public function index(Request $request, TimetableService $service): Response
    {
        Gate::authorize('access-timetable-management');

        return Inertia::render('admin/Timetables', [
            'timetables' => $service->adminIndex($request->integer('session') ?: null, $request->integer('term') ?: null, $request->integer('grade') ?: null),
            'sessions' => AcademicSession::query()->orderByDesc('starts_on')->get(['id', 'name']),
            'terms' => SchoolTerm::query()->with('academicSession:id,name')->orderByDesc('starts_on')->get(['id', 'academic_session_id', 'name', 'code', 'starts_on', 'ends_on']),
            'grades' => SchoolGrade::query()->where('is_active', true)->orderBy('sort_order')->get(['id', 'name', 'code']),
        ]);
    }

    public function storeTerm(Request $request): void
    {
        Gate::authorize('manage-timetables');
        $data = $request->validate(['academic_session_id' => ['required', 'exists:academic_sessions,id'], 'name' => ['required', 'string', 'max:80'], 'code' => ['required', 'string', 'max:32'], 'starts_on' => ['required', 'date'], 'ends_on' => ['required', 'date', 'after_or_equal:starts_on'], 'sequence' => ['required', 'integer', 'min:1', 'max:9']]);
        SchoolTerm::query()->create([...$data, 'created_by_user_id' => $request->user()->id]);
    }

    public function storeBlock(Request $request): void
    {
        Gate::authorize('manage-timetables');
        $data = $request->validate(['academic_session_id' => ['required', 'exists:academic_sessions,id'], 'school_term_id' => ['required', 'exists:school_terms,id'], 'day_of_week' => ['required', 'integer', 'between:1,7'], 'label' => ['required', 'string', 'max:80'], 'starts_at' => ['required', 'date_format:H:i'], 'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'], 'block_type' => ['required', Rule::in([TimetableBlock::TEACHING, TimetableBlock::BREAK, TimetableBlock::ASSEMBLY, TimetableBlock::NON_TEACHING])], 'sequence' => ['required', 'integer', 'min:1', 'max:99']]);
        abort_if($data['academic_session_id'] !== SchoolTerm::query()->whereKey($data['school_term_id'])->value('academic_session_id'), 422, 'The term does not belong to that session.');
        TimetableBlock::query()->create($data);
    }

    public function store(Request $request, TimetableService $service): void
    {
        Gate::authorize('manage-timetables');
        $service->create($request->user(), $request->validate(['school_term_id' => ['required', 'exists:school_terms,id'], 'school_grade_id' => ['required', 'exists:school_grades,id']]));
    }

    public function show(Timetable $timetable, TimetableService $service): Response
    {
        Gate::authorize('access-timetable-management');

        $term = SchoolTerm::query()->findOrFail($timetable->school_term_id);

        return Inertia::render('admin/TimetableShow', ['timetable' => $service->serialize($timetable), 'blocks' => $term->blocks()->where('is_active', true)->orderBy('day_of_week')->orderBy('sequence')->get(['id', 'label', 'day_of_week', 'starts_at', 'ends_at', 'block_type']), 'offerings' => AcademicOffering::query()->with(['subject:id,name,code', 'teachingAssignments.teacherRecord:id,first_name,last_name'])->where('academic_session_id', $timetable->academic_session_id)->where('school_grade_id', $timetable->school_grade_id)->get(), 'teachers' => TeacherRecord::query()->whereNotNull('activated_at')->whereNull('deactivated_at')->orderBy('last_name')->get(['id', 'first_name', 'last_name'])]);
    }

    public function addEntry(Request $request, Timetable $timetable, TimetableService $service): void
    {
        Gate::authorize('manage-timetables');
        $service->addEntry($request->user(), $timetable, $request->validate(['timetable_block_id' => ['required', 'exists:timetable_blocks,id'], 'academic_offering_id' => ['nullable', 'exists:academic_offerings,id'], 'teaching_assignment_id' => ['nullable', 'exists:teaching_assignments,id'], 'title' => ['nullable', 'string', 'max:160']]));
    }

    public function transition(Request $request, Timetable $timetable, string $state, TimetableService $service): void
    {
        $gate = in_array($state, [Timetable::READY_FOR_REVIEW, Timetable::RETURNED], true) ? 'manage-timetables' : (in_array($state, [Timetable::APPROVED], true) ? 'review-timetables' : 'publish-timetables');
        Gate::authorize($gate);
        $service->transition($request->user(), $timetable, $state, $request->string('feedback')->toString() ?: null);
    }
}
