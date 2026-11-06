<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ExaminationDraft;
use App\Models\ExaminationImportJob;
use App\Services\ExaminationImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class ExaminationImportController extends Controller
{
    public function store(Request $request, ExaminationDraft $examination, ExaminationImportService $service): RedirectResponse
    {
        Gate::authorize('update', $examination);
        $data = $request->validate(['document' => ['required', 'file', 'max:5120', 'extensions:docx', 'mimetypes:application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/octet-stream']]);
        $job = $service->import($request->user(), $examination, $data['document']);

        return back()->with('status', $job->status === 'failed' ? 'The Word import failed safely. Review the reported errors.' : 'Word document extracted. Review every question and warning before confirmation.');
    }

    public function confirm(Request $request, ExaminationDraft $examination, ExaminationImportJob $importJob, ExaminationImportService $service): RedirectResponse
    {
        Gate::authorize('update', $examination);
        $request->validate(['confirmed' => ['accepted']]);
        $service->confirm($request->user(), $examination, $importJob);

        return back()->with('status', 'Reviewed import applied to the editable draft. Validate and correct every question before submission.');
    }
}
