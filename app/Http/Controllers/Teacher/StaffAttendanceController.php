<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\StaffAttendanceRecord;
use App\Services\StaffAttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class StaffAttendanceController extends Controller
{
    public function index(Request $request, StaffAttendanceService $service): Response
    {
        $teacher = $service->activeTeacher($request->user());
        $record = StaffAttendanceRecord::query()->with(['reportingPoint:id,name', 'verifier:id,name'])
            ->where('teacher_record_id', $teacher->id)->latest('checked_in_at')->first();
        $workday = null;
        try {
            $scheduled = $service->scheduledWorkday($teacher);
            $workday = [
                'date' => $scheduled->work_date->toDateString(),
                'opens_at' => $scheduled->opens_at,
                'late_after' => $scheduled->late_after,
                'closes_at' => $scheduled->closes_at,
                'point_name' => $scheduled->reportingPoint->name,
                'point_instructions' => $scheduled->reportingPoint->instructions,
                'verification_method' => $scheduled->reportingPoint->verification_method,
                'enforcement_ready' => (bool) config('keystone.attendance.enforcement_approved')
                    && $scheduled->reportingPoint->status === 'active'
                    && $scheduled->reportingPoint->approved_at !== null
                    && $scheduled->reportingPoint->coverage_tested_at !== null,
            ];
        } catch (ValidationException) {
            // The page still explains the unscheduled state.
        }

        return Inertia::render('teacher/Attendance', [
            'teacher' => ['first_name' => $teacher->first_name, 'full_name' => trim($teacher->first_name.' '.$teacher->last_name)],
            'timezone' => (string) config('keystone.attendance.timezone'),
            'workday' => $workday,
            'latest_record' => $record === null ? null : [
                'date' => $record->attendance_date->toDateString(),
                'checked_in_at' => $record->checked_in_at->toIso8601String(),
                'effective_check_in_at' => $record->effective_check_in_at?->toIso8601String(),
                'status' => $record->status,
                'late_status' => $record->effective_late_status ?? $record->late_status,
                'point_name' => $record->reportingPoint->name,
                'verification_method' => $record->verification_method,
            ],
        ]);
    }

    public function challenge(Request $request, StaffAttendanceService $service): JsonResponse
    {
        $this->limit($request, 'challenge');

        return response()->json($service->issueChallenge($request->user(), $request->ip()));
    }

    public function checkIn(Request $request, StaffAttendanceService $service): JsonResponse
    {
        $this->limit($request, 'check-in');
        $validated = $request->validate([
            'challenge_id' => ['required', 'uuid'],
            'nonce' => ['required', 'string', 'size:64'],
            'verifier_id' => ['required', 'integer', 'min:1'],
            'signed_at' => ['required', 'integer', 'min:1'],
            'signature' => ['required', 'string', 'max:256'],
        ]);
        $record = $service->checkIn($request->user(), $validated);

        return response()->json([
            'message' => 'Attendance registered successfully.',
            'record' => ['checked_in_at' => $record->checked_in_at->toIso8601String(), 'late_status' => $record->late_status],
        ], 201);
    }

    private function limit(Request $request, string $action): void
    {
        $key = 'attendance:'.$action.':'.$request->user()->id.':'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            throw ValidationException::withMessages(['attendance' => 'Too many attendance attempts. Please wait before trying again.']);
        }
        RateLimiter::hit($key, 300);
    }
}
