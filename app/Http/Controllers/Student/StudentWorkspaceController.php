<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\StudentRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

final class StudentWorkspaceController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $record = StudentRecord::query()
            ->where('user_id', $request->user()->id)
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

        Gate::authorize('view', $record);

        return Inertia::render('student/PortalEntry', [
            'student' => [
                'first_name' => $record->first_name,
                'last_name' => $record->last_name,
                'registration_number' => $record->registration_number,
                'admission_section' => $record->admission_section,
                'admission_year' => $record->admission_year,
            ],
            'status' => $request->session()->get('status'),
        ]);
    }
}
