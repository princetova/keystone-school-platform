<?php

namespace App\Http\Controllers\Admissions;

use App\Http\Controllers\Controller;
use App\Models\AdmissionEnquiry;
use App\Services\AdmissionEnquiryDelivery;
use App\Services\AdmissionEnquiryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class EnquiryManagementController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless(config('admissions.enabled'), 404);
        $filter = $request->validate(['status' => ['nullable', Rule::in(AdmissionEnquiry::STATUSES)]]);
        $entries = AdmissionEnquiry::query()->when($filter['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest('id')->paginate(20)->withQueryString();
        $entries->through(fn (AdmissionEnquiry $entry): array => $entry->only(['id', 'reference', 'parent_name', 'intended_grade', 'boarding_preference', 'status', 'created_at']));

        return Inertia::render('public/admissions/EnquiryRegister', ['entries' => $entries, 'active_status' => $filter['status'] ?? '', 'notice' => $request->session()->get('status')]);
    }

    public function show(Request $request, AdmissionEnquiry $enquiry): Response
    {
        abort_unless(config('admissions.enabled'), 404);

        return Inertia::render('public/admissions/EnquiryRecord', ['enquiry' => $enquiry->only(['id', 'reference', 'parent_name', 'phone', 'email', 'intended_grade', 'boarding_preference', 'message', 'status', 'created_at']),
            'notifications' => $enquiry->notifications()->orderBy('id')->get(['id', 'channel', 'recipient', 'part_index', 'part_count', 'status', 'attempts', 'accepted_at', 'last_error']),
            'activities' => $enquiry->activities()->latest('id')->get(), 'notice' => $request->session()->get('status')]);
    }

    public function update(Request $request, AdmissionEnquiry $enquiry, AdmissionEnquiryService $service): RedirectResponse
    {
        abort_unless(config('admissions.enabled'), 404);
        $data = $request->validate(['status' => ['required', Rule::in(AdmissionEnquiry::STATUSES)], 'note' => ['nullable', 'string', 'max:2000']]);
        $service->transition($enquiry, $request->user(), $data['status'], $data['note'] ?? null);

        return back()->with('status', 'Enquiry status saved. The change is recorded in its history.');
    }

    public function retry(Request $request, AdmissionEnquiry $enquiry, AdmissionEnquiryDelivery $delivery): RedirectResponse
    {
        abort_unless(config('admissions.enabled'), 404);
        $enquiry->activities()->create(['actor_user_id' => $request->user()->id, 'event' => 'notification_retry_requested']);
        $enquiry->notifications()->whereIn('status', ['failed', 'unconfigured'])->update(['attempts' => 0, 'available_at' => now()]);
        $delivery->forEnquiry($enquiry);

        return back()->with('status', 'Notification retry processed. Check the separate notification states below.');
    }
}
