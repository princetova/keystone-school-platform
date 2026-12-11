<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\TeacherRecord;
use App\Services\TimetableService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

final class StaffTimetableController extends Controller
{
    public function __invoke(Request $request, TimetableService $service): Response
    {
        Gate::authorize('access-staff-portal');
        $teacher = TeacherRecord::query()->where('user_id', $request->user()->id)->whereNotNull('activated_at')->whereNull('deactivated_at')->firstOrFail();

        return Inertia::render('teacher/Timetable', ['teacher' => ['first_name' => $teacher->first_name, 'full_name' => trim($teacher->first_name.' '.$teacher->last_name), 'email' => $teacher->email], 'entries' => $service->forTeacher($teacher)]);
    }
}
