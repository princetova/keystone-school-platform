<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Services\AnnouncementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class NotificationController extends Controller
{
    public function index(Request $request, AnnouncementService $service): Response
    {
        $items = $service->visibleFor($request->user());

        return Inertia::render('notifications/Index', ['notifications' => $items->map(fn (Announcement $announcement): array => $service->payload($announcement, $request->user()))->values(), 'unread_count' => $items->filter(fn (Announcement $announcement): bool => $announcement->reads->isEmpty())->count()]);
    }

    public function show(Request $request, Announcement $announcement, AnnouncementService $service): Response
    {
        abort_unless($service->canView($request->user(), $announcement), 404);

        return Inertia::render('notifications/Show', ['notification' => $service->payload($announcement, $request->user())]);
    }

    public function read(Request $request, Announcement $announcement, AnnouncementService $service): RedirectResponse
    {
        $service->markRead($request->user(), $announcement);

        return back()->with('status', 'Announcement marked as read.');
    }
}
