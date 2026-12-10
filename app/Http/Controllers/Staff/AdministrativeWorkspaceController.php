<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\AdministrativeWorkspaceService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class AdministrativeWorkspaceController extends Controller
{
    public function __invoke(Request $request, AdministrativeWorkspaceService $workspace): Response
    {
        return Inertia::render('admin/Portal', [
            ...$workspace->dashboard($request->user()),
            'status' => $request->session()->get('status'),
        ]);
    }
}
