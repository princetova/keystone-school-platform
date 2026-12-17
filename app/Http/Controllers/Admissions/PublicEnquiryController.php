<?php

namespace App\Http\Controllers\Admissions;

use App\Http\Controllers\Controller;
use App\Models\AdmissionEnquiry;
use App\Services\AdmissionEnquiryDelivery;
use App\Services\AdmissionEnquiryFormToken;
use App\Services\AdmissionEnquiryService;
use App\Services\AdmissionEnquiryWhatsApp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

use function Illuminate\Support\defer;

class PublicEnquiryController extends Controller
{
    public function create(Request $request, AdmissionEnquiryFormToken $tokens): Response|JsonResponse
    {
        abort_unless(config('admissions.enabled'), 404);
        $owner = $request->session()->get('admission_enquiry_owner');
        if (! is_string($owner)) {
            $owner = Str::random(40);
            $request->session()->put('admission_enquiry_owner', $owner);
        }
        $props = ['submission_token' => $tokens->issue($owner)];

        return $request->wantsJson() ? response()->json($props) : Inertia::render('public/admissions/Enquiry', $props);
    }

    public function store(Request $request, AdmissionEnquiryFormToken $tokens, AdmissionEnquiryService $service, AdmissionEnquiryDelivery $delivery): RedirectResponse|JsonResponse
    {
        abort_unless(config('admissions.enabled'), 404);
        if (is_string($request->input('phone'))) {
            $request->merge(['phone' => preg_replace('/[\s()-]+/', '', $request->input('phone'))]);
        }
        $validated = $request->validate([
            'parent_name' => ['required', 'string', 'min:2', 'max:150', 'not_regex:/[\r\n]/'],
            'phone' => ['required', 'string', 'max:32', 'regex:/^(?:0[0-9]{10}|\+[1-9][0-9]{7,14})$/D'],
            'email' => ['required', 'string', 'email:rfc', 'max:254'],
            'intended_grade' => ['required', 'string', 'max:80'],
            'boarding_preference' => ['required', Rule::in(['day', 'boarding', 'not_sure'])],
            'message' => ['required', 'string', 'min:5', 'max:4000'],
            'privacy_acknowledged' => ['accepted'],
            'submission_token' => ['required', 'string', 'max:2048'],
            'website' => ['prohibited'],
        ], ['phone.regex' => 'Enter an 11-digit Nigerian phone number or an international number starting with +.']);
        $nonce = $tokens->verify($validated['submission_token'], (string) $request->session()->get('admission_enquiry_owner'));
        $enquiry = $service->receive($nonce, [
            'parent_name' => trim($validated['parent_name']), 'phone' => $validated['phone'],
            'email' => Str::lower(trim($validated['email'])), 'intended_grade' => trim($validated['intended_grade']),
            'boarding_preference' => $validated['boarding_preference'], 'message' => trim($validated['message']),
        ]);
        $created = $enquiry->wasRecentlyCreated;
        $request->session()->put('admission_enquiry_reference', $enquiry->reference);
        if ($created && ! $request->wantsJson() && config('admissions.whatsapp.mode') === 'click_to_chat') {
            $request->session()->put('admission_enquiry_auto_whatsapp', true);
        }
        // This runs only after the database transaction commits. Delivery errors
        // are isolated by the outbox service and never invalidate receipt.
        defer(fn () => $delivery->forEnquiry($enquiry), 'admission-enquiry-'.$enquiry->id);

        return $request->wantsJson()
            ? response()->json(['received' => true, 'reference' => $enquiry->reference], $created ? 201 : 200)
            : redirect()->route('admissions.enquiry.received', status: 303);
    }

    public function received(Request $request, AdmissionEnquiryWhatsApp $whatsapp): Response|RedirectResponse
    {
        abort_unless(config('admissions.enabled'), 404);
        $enquiry = $this->sessionEnquiry($request);
        if ($enquiry === null) {
            return redirect()->route('admissions.enquiry.create');
        }

        Inertia::encryptHistory();

        return Inertia::render('public/admissions/EnquiryReceived', [
            'reference' => $enquiry->reference,
            'whatsapp' => [
                'message' => $whatsapp->clickToChatMessage($enquiry),
                'primary_href' => route('admissions.enquiry.whatsapp', ['line' => '1'], absolute: false),
                'secondary_href' => route('admissions.enquiry.whatsapp', ['line' => '2'], absolute: false),
                'auto_open' => (bool) $request->session()->pull('admission_enquiry_auto_whatsapp', false),
            ],
        ]);
    }

    public function whatsapp(Request $request, string $line, AdmissionEnquiryWhatsApp $whatsapp): RedirectResponse
    {
        abort_unless(config('admissions.enabled'), 404);
        $enquiry = $this->sessionEnquiry($request);
        if ($enquiry === null) {
            return redirect()->route('admissions.enquiry.create');
        }

        return redirect()->away($whatsapp->clickToChatUrl($enquiry, $line), 303)->header('Referrer-Policy', 'no-referrer');
    }

    private function sessionEnquiry(Request $request): ?AdmissionEnquiry
    {
        $reference = $request->session()->get('admission_enquiry_reference');

        return is_string($reference) ? AdmissionEnquiry::query()->where('reference', $reference)->first() : null;
    }
}
