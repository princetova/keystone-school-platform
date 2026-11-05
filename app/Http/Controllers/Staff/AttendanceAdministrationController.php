<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AttendanceReportingPoint;
use App\Models\AttendanceVerifier;
use App\Models\AttendanceWorkday;
use App\Models\StaffAttendanceCorrection;
use App\Models\StaffAttendanceEvent;
use App\Models\StaffAttendanceException;
use App\Models\StaffAttendanceRecord;
use App\Models\TeacherRecord;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class AttendanceAdministrationController extends Controller
{
    public function index(Request $request): Response
    {
        $timezone = (string) config('keystone.attendance.timezone');
        $today = CarbonImmutable::now($timezone)->toDateString();
        $filters = $request->validate(['date' => ['nullable', 'date'], 'teacher' => ['nullable', 'integer'], 'late_only' => ['nullable', 'boolean']]);
        $date = $filters['date'] ?? $today;
        $records = StaffAttendanceRecord::query()->with(['teacherRecord:id,first_name,last_name', 'reportingPoint:id,name'])
            ->whereDate('attendance_date', $date)
            ->when(isset($filters['teacher']), fn ($query) => $query->where('teacher_record_id', $filters['teacher']))
            ->when((bool) ($filters['late_only'] ?? false), fn ($query) => $query->where(fn ($nested) => $nested->where('effective_late_status', 'late')->orWhere(fn ($fallback) => $fallback->whereNull('effective_late_status')->where('late_status', 'late'))))
            ->latest('checked_in_at')->get();

        $workdays = AttendanceWorkday::query()->with(['reportingPoint:id,name', 'teachers:id,first_name,last_name'])->whereDate('work_date', $date)->get();
        $scheduled = $workdays->sum(fn (AttendanceWorkday $workday): int => $workday->teachers->count());
        $exceptions = StaffAttendanceException::query()->with('teacherRecord:id,first_name,last_name')
            ->whereNull('revoked_at')->whereDate('date_from', '<=', $date)->whereDate('date_to', '>=', $date)->get();
        $cutoffPassed = $workdays->contains(function (AttendanceWorkday $workday) use ($timezone): bool {
            $cutoff = CarbonImmutable::parse($workday->work_date->toDateString().' '.$workday->attendance_cutoff, $timezone);

            return CarbonImmutable::now($timezone)->gte($cutoff);
        });
        $accountedTeacherIds = $records->pluck('teacher_record_id')->merge($exceptions->pluck('teacher_record_id'))->unique();
        $unaccounted = max(0, $scheduled - $accountedTeacherIds->count());

        return Inertia::render('staff/AttendanceAdministration', [
            'timezone' => $timezone,
            'today' => $today,
            'filters' => ['date' => $date, 'teacher' => $filters['teacher'] ?? null, 'late_only' => (bool) ($filters['late_only'] ?? false)],
            'overview' => ['scheduled' => $scheduled, 'present' => $records->count(), 'late' => $records->filter(fn ($record) => ($record->effective_late_status ?? $record->late_status) === 'late')->count(), 'authorized_exception' => $exceptions->count(), 'pending' => $cutoffPassed ? 0 : $unaccounted, 'absent' => $cutoffPassed ? $unaccounted : 0, 'cutoff_passed' => $cutoffPassed],
            'records' => $records->map(fn (StaffAttendanceRecord $record) => ['id' => $record->id, 'teacher_name' => trim($record->teacherRecord->first_name.' '.$record->teacherRecord->last_name), 'date' => $record->attendance_date->toDateString(), 'day' => $record->attendance_date->setTimezone($timezone)->format('l'), 'checked_in_at' => ($record->effective_check_in_at ?? $record->checked_in_at)->toIso8601String(), 'captured_at' => $record->checked_in_at->toIso8601String(), 'status' => $record->status, 'late_status' => $record->effective_late_status ?? $record->late_status, 'point_name' => $record->reportingPoint->name, 'verification_method' => $record->verification_method]),
            'teachers' => TeacherRecord::query()->whereNotNull('activated_at')->whereNull('deactivated_at')->orderBy('last_name')->get(['id', 'first_name', 'last_name'])->map(fn ($teacher) => ['id' => $teacher->id, 'name' => trim($teacher->first_name.' '.$teacher->last_name)]),
            'reporting_points' => AttendanceReportingPoint::query()->with('verifiers:id,attendance_reporting_point_id,name,status,fingerprint')->latest()->get(),
            'workdays' => $workdays->map(fn ($workday) => ['id' => $workday->id, 'date' => $workday->work_date->toDateString(), 'point_name' => $workday->reportingPoint->name, 'opens_at' => $workday->opens_at, 'late_after' => $workday->late_after, 'cutoff' => $workday->attendance_cutoff, 'closes_at' => $workday->closes_at, 'scheduled_count' => $workday->teachers->count()]),
            'exceptions' => $exceptions->map(fn (StaffAttendanceException $exception) => ['id' => $exception->id, 'teacher_name' => trim($exception->teacherRecord->first_name.' '.$exception->teacherRecord->last_name), 'type' => $exception->type, 'date_from' => $exception->date_from->toDateString(), 'date_to' => $exception->date_to->toDateString(), 'reason' => $exception->reason]),
            'corrections' => StaffAttendanceCorrection::query()->latest('created_at')->limit(100)->get(),
            'enforcement_approved' => (bool) config('keystone.attendance.enforcement_approved'),
        ]);
    }

    public function storePoint(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120', 'unique:attendance_reporting_points,name'], 'instructions' => ['nullable', 'string', 'max:500'], 'verification_method' => ['required', Rule::in(['signed_network', 'managed_station'])], 'verifier_url' => ['nullable', 'url:https', 'max:500'], 'status' => ['required', Rule::in(['draft', 'pilot'])], 'coverage_notes' => ['nullable', 'string', 'max:5000']]);
        AttendanceReportingPoint::query()->create($data + ['timezone' => config('keystone.attendance.timezone'), 'created_by_user_id' => $request->user()->id, 'updated_by_user_id' => $request->user()->id]);

        return back()->with('status', 'Attendance reporting point saved in non-enforcing mode.');
    }

    public function activatePoint(Request $request, AttendanceReportingPoint $point): RedirectResponse
    {
        $data = $request->validate(['coverage_notes' => ['required', 'string', 'min:20', 'max:5000']]);
        if (! config('keystone.attendance.enforcement_approved')) {
            throw ValidationException::withMessages(['point' => 'Strict enforcement is disabled in server configuration pending infrastructure approval.']);
        }
        if (blank($point->verifier_url) || ! $point->verifiers()->where('status', 'active')->exists()) {
            throw ValidationException::withMessages(['point' => 'An HTTPS verifier URL and an active verifier are required.']);
        }
        $point->update(['status' => 'active', 'coverage_tested_at' => now(), 'coverage_notes' => $data['coverage_notes'], 'approved_at' => now(), 'updated_by_user_id' => $request->user()->id]);

        return back()->with('status', 'The reporting point is active after recorded approval.');
    }

    public function storeVerifier(Request $request): RedirectResponse
    {
        $data = $request->validate(['attendance_reporting_point_id' => ['required', 'exists:attendance_reporting_points,id'], 'name' => ['required', 'string', 'max:120'], 'method' => ['required', Rule::in(['signed_network', 'managed_station'])], 'public_key' => ['required', 'string', 'max:64'], 'status' => ['required', Rule::in(['disabled', 'pilot', 'active'])]]);
        $decoded = base64_decode($data['public_key'], true);
        if ($decoded === false || strlen($decoded) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES) {
            throw ValidationException::withMessages(['public_key' => 'Provide a valid base64 Ed25519 public key.']);
        }
        AttendanceVerifier::query()->create($data + ['fingerprint' => hash('sha256', $decoded), 'last_rotated_at' => now(), 'created_by_user_id' => $request->user()->id]);

        return back()->with('status', 'Attendance verifier saved.');
    }

    public function storeWorkday(Request $request): RedirectResponse
    {
        $data = $request->validate(['attendance_reporting_point_id' => ['required', 'exists:attendance_reporting_points,id'], 'work_date' => ['required', 'date'], 'opens_at' => ['required', 'date_format:H:i'], 'late_after' => ['nullable', 'date_format:H:i'], 'attendance_cutoff' => ['required', 'date_format:H:i', 'after:opens_at'], 'closes_at' => ['required', 'date_format:H:i', 'after:attendance_cutoff'], 'teacher_record_ids' => ['required', 'array', 'min:1'], 'teacher_record_ids.*' => ['integer', 'distinct', 'exists:teacher_records,id']]);
        DB::transaction(function () use ($data, $request): void {
            $workday = AttendanceWorkday::query()->create([
                'attendance_reporting_point_id' => $data['attendance_reporting_point_id'],
                'work_date' => $data['work_date'],
                'opens_at' => $data['opens_at'],
                'late_after' => $data['late_after'] ?? null,
                'attendance_cutoff' => $data['attendance_cutoff'],
                'closes_at' => $data['closes_at'],
                'status' => 'scheduled',
                'created_by_user_id' => $request->user()->id,
                'updated_by_user_id' => $request->user()->id,
            ]);
            $workday->teachers()->sync($data['teacher_record_ids']);
        });

        return back()->with('status', 'Attendance workday scheduled for the selected teachers.');
    }

    public function storeException(Request $request): RedirectResponse
    {
        $data = $request->validate(['teacher_record_id' => ['required', 'exists:teacher_records,id'], 'date_from' => ['required', 'date'], 'date_to' => ['required', 'date', 'after_or_equal:date_from'], 'type' => ['required', Rule::in(['approved_leave', 'authorized_absence', 'off_campus_duty', 'network_outage'])], 'reason' => ['required', 'string', 'min:10', 'max:500']]);
        StaffAttendanceException::query()->create($data + ['approved_by_user_id' => $request->user()->id]);

        return back()->with('status', 'Authorized attendance exception recorded.');
    }

    public function correct(Request $request, StaffAttendanceRecord $record): RedirectResponse
    {
        $data = $request->validate(['effective_check_in_at' => ['required', 'date'], 'effective_late_status' => ['required', Rule::in(['on_time', 'late', 'not_configured'])], 'reason' => ['required', 'string', 'min:10', 'max:500']]);
        DB::transaction(function () use ($record, $data, $request): void {
            StaffAttendanceCorrection::query()->create(['staff_attendance_record_id' => $record->id, 'previous_effective_check_in_at' => $record->effective_check_in_at ?? $record->checked_in_at, 'new_effective_check_in_at' => $data['effective_check_in_at'], 'previous_effective_late_status' => $record->effective_late_status ?? $record->late_status, 'new_effective_late_status' => $data['effective_late_status'], 'reason' => $data['reason'], 'corrected_by_user_id' => $request->user()->id, 'created_at' => now()]);
            $record->update(['effective_check_in_at' => $data['effective_check_in_at'], 'effective_late_status' => $data['effective_late_status']]);
            StaffAttendanceEvent::query()->create(['staff_attendance_record_id' => $record->id, 'teacher_record_id' => $record->teacher_record_id, 'attendance_workday_id' => $record->attendance_workday_id, 'actor_user_id' => $request->user()->id, 'event_type' => 'manual_correction', 'context' => ['reason' => $data['reason']], 'created_at' => now()]);
        });

        return back()->with('status', 'Attendance correction recorded without altering the original captured timestamp.');
    }
}
