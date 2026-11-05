<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\CorrectTeachingAssignmentRequest;
use App\Http\Requests\Teacher\RevokeTeachingAssignmentRequest;
use App\Http\Requests\Teacher\StoreTeachingAssignmentRequest;
use App\Models\AcademicOffering;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Services\TeachingAssignmentService;
use Illuminate\Http\RedirectResponse;

final class TeachingAssignmentController extends Controller
{
    public function store(
        StoreTeachingAssignmentRequest $request,
        TeachingAssignmentService $assignments,
    ): RedirectResponse {
        $validated = $request->validated();
        /** @var User $actor */
        $actor = $request->user();

        $assignments->assign(
            TeacherRecord::query()->whereKey($validated['teacher_record_id'])->firstOrFail(),
            AcademicOffering::query()->whereKey($validated['academic_offering_id'])->firstOrFail(),
            $actor,
            filled($validated['reason'] ?? null) ? trim($validated['reason']) : null,
        );

        return to_route('staff.teachers.index')->with('status', 'Teaching assignment recorded.');
    }

    public function correct(
        CorrectTeachingAssignmentRequest $request,
        TeachingAssignment $teachingAssignment,
        TeachingAssignmentService $assignments,
    ): RedirectResponse {
        $validated = $request->validated();
        /** @var User $actor */
        $actor = $request->user();

        $assignments->correct(
            $teachingAssignment,
            AcademicOffering::query()->whereKey($validated['academic_offering_id'])->firstOrFail(),
            $actor,
            trim($validated['reason']),
        );

        return to_route('staff.teachers.index')->with('status', 'Teaching assignment correction recorded without deleting history.');
    }

    public function revoke(
        RevokeTeachingAssignmentRequest $request,
        TeachingAssignment $teachingAssignment,
        TeachingAssignmentService $assignments,
    ): RedirectResponse {
        $validated = $request->validated();
        /** @var User $actor */
        $actor = $request->user();

        $assignments->revoke($teachingAssignment, $actor, trim($validated['reason']));

        return to_route('staff.teachers.index')->with('status', 'Teaching assignment revoked and retained in history.');
    }
}
