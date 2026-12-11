<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\ExaminationMonitoringService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class ExaminationMonitoringController extends Controller
{
    public function __invoke(Request $request, ExaminationMonitoringService $service): Response
    {
        return Inertia::render('admin/examinations/Monitoring', [
            ...$service->dashboard($request),
        ]);
    }
}
