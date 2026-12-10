<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\StaffWorkspaceService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class StaffWorkspaceController extends Controller
{
    public function __invoke(Request $request, StaffWorkspaceService $workspace): Response
    {
        return Inertia::render('staff/Portal', [
            ...$workspace->dashboard($request->user()),
            'status' => $request->session()->get('status'),
        ]);
    }
}
