<?php

namespace App\Http\Controllers\Finance;

use App\Models\AcademicSession;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\FinancialAdjustment;
use App\Models\SchoolGrade;
use App\Models\SchoolTerm;
use App\Models\StudentRecord;
use App\Models\User;
use App\Services\FinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class FinanceController
{
    public function __construct(private readonly FinanceService $finance) {}

    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);
        $structures = FeeStructure::query()->with(['academicSession', 'schoolTerm', 'schoolGrade'])->latest()->paginate(20)->withQueryString();
        $invoices = FeeInvoice::query()->with('studentRecord')->latest()->paginate(20, ['*'], 'invoices_page')->withQueryString();
        $payments = FeePayment::query()->with('studentRecord')->latest()->paginate(20, ['*'], 'payments_page')->withQueryString();

        return Inertia::render('admin/Finance', [
            'summary' => ['issued_invoices' => FeeInvoice::query()->where('state', FeeInvoice::STATE_ISSUED)->count(), 'pending_payments' => FeePayment::query()->where('state', FeePayment::STATE_PENDING)->count(), 'posted_payments' => FeePayment::query()->where('state', FeePayment::STATE_POSTED)->count()],
            'structures' => $structures->through(fn (FeeStructure $item): array => ['id' => $item->id, 'category' => $item->category, 'amount_minor' => $item->amount_minor, 'currency' => $item->currency, 'state' => $item->state, 'session' => $item->academicSession?->name, 'term' => $item->schoolTerm?->name, 'grade' => $item->schoolGrade?->name]),
            'invoices' => $invoices->through(fn (FeeInvoice $item): array => ['id' => $item->id, 'invoice_number' => $item->invoice_number, 'student' => $item->studentRecord?->registration_number, 'total_minor' => $item->total_minor, 'state' => $item->state, 'issued_at' => $item->issued_at?->toIso8601String()]),
            'payments' => $payments->through(fn (FeePayment $item): array => ['id' => $item->id, 'payment_reference' => $item->payment_reference, 'student' => $item->studentRecord?->registration_number, 'amount_minor' => $item->amount_minor, 'state' => $item->state, 'method' => $item->method]),
            'options' => ['sessions' => AcademicSession::query()->orderByDesc('starts_on')->get(['id', 'name']), 'terms' => SchoolTerm::query()->latest('starts_on')->get(['id', 'academic_session_id', 'name']), 'grades' => SchoolGrade::query()->where('is_active', true)->orderBy('sort_order')->get(['id', 'name']), 'students' => StudentRecord::query()->whereNotNull('registration_number')->orderBy('registration_number')->limit(500)->get(['id', 'registration_number', 'first_name', 'last_name'])],
            'capabilities' => ['manage_structures' => $user->can_manage_fee_structures, 'review_structures' => $user->can_review_fee_structures, 'issue_invoices' => $user->can_issue_invoices, 'adjustments' => $user->can_manage_financial_adjustments, 'record_payments' => $user->can_record_payments, 'verify_payments' => $user->can_verify_payments],
        ]);
    }

    public function storeStructure(Request $request): RedirectResponse
    {
        $data = $request->validate(['academic_session_id' => ['required', 'integer', 'exists:academic_sessions,id'], 'school_term_id' => ['required', 'integer', 'exists:school_terms,id'], 'school_grade_id' => ['nullable', 'integer', 'exists:school_grades,id'], 'category' => ['required', 'string', 'max:80'], 'description' => ['nullable', 'string', 'max:180'], 'amount_minor' => ['required', 'integer', 'min:1'], 'effective_from' => ['required', 'date'], 'effective_until' => ['nullable', 'date', 'after_or_equal:effective_from']]);
        $this->finance->createFeeStructure($request->user(), $data);

        return back()->with('status', 'Fee structure saved as a draft.');
    }

    public function transitionStructure(Request $request, FeeStructure $feeStructure, string $state): RedirectResponse
    {
        $this->finance->transitionFeeStructure($request->user(), $feeStructure, $state, $request->string('feedback')->toString() ?: null);

        return back()->with('status', 'Fee structure workflow updated.');
    }

    public function issueInvoice(Request $request): RedirectResponse
    {
        $data = $request->validate(['student_record_id' => ['required', 'integer', 'exists:student_records,id'], 'academic_session_id' => ['required', 'integer', 'exists:academic_sessions,id'], 'school_term_id' => ['required', 'integer', 'exists:school_terms,id'], 'fee_structure_ids' => ['required', 'array', 'min:1'], 'fee_structure_ids.*' => ['integer', 'exists:fee_structures,id'], 'due_date' => ['nullable', 'date'], 'idempotency_key' => ['nullable', 'string', 'max:120']]);
        $this->finance->issueInvoice($request->user(), $data);

        return back()->with('status', 'Invoice issued.');
    }

    public function recordPayment(Request $request): RedirectResponse
    {
        $data = $request->validate(['student_record_id' => ['required', 'integer', 'exists:student_records,id'], 'amount_minor' => ['required', 'integer', 'min:1'], 'payment_date' => ['required', 'date'], 'method' => ['required', 'string', 'max:40'], 'payment_reference' => ['nullable', 'string', 'max:50'], 'external_reference' => ['nullable', 'string', 'max:120'], 'evidence_reference' => ['nullable', 'string', 'max:255'], 'idempotency_key' => ['nullable', 'string', 'max:120']]);
        $this->finance->recordPayment($request->user(), $data);

        return back()->with('status', 'Payment recorded and awaiting verification.');
    }

    public function decidePayment(Request $request, FeePayment $feePayment, string $state): RedirectResponse
    {
        $request->validate(['reason' => ['nullable', 'string', 'max:1000']]);
        $this->finance->verifyPayment($request->user(), $feePayment, $state, $request->string('reason')->toString() ?: null);

        return back()->with('status', 'Payment verification state updated.');
    }

    public function postPayment(Request $request, FeePayment $feePayment): RedirectResponse
    {
        $this->finance->postPayment($request->user(), $feePayment);

        return back()->with('status', 'Payment posted and receipt issued.');
    }

    public function allocatePayment(Request $request, FeePayment $feePayment): RedirectResponse
    {
        $data = $request->validate(['fee_invoice_id' => ['required', 'integer', 'exists:fee_invoices,id'], 'amount_minor' => ['required', 'integer', 'min:1']]);
        $this->finance->allocatePayment($request->user(), $feePayment, FeeInvoice::query()->whereKey($data['fee_invoice_id'])->firstOrFail(), (int) $data['amount_minor']);

        return back()->with('status', 'Payment allocation recorded.');
    }

    public function reversePayment(Request $request, FeePayment $feePayment): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'min:3', 'max:1000']]);
        $this->finance->reversePayment($request->user(), $feePayment, $data['reason']);

        return back()->with('status', 'Payment reversed with an auditable ledger entry.');
    }

    public function requestAdjustment(Request $request, FeeInvoice $feeInvoice): RedirectResponse
    {
        $data = $request->validate(['kind' => ['required', 'in:discount,credit,correction'], 'amount_minor' => ['required', 'integer', 'min:1'], 'reason' => ['required', 'string', 'min:3', 'max:2000']]);
        $this->finance->requestAdjustment($request->user(), $feeInvoice, $data);

        return back()->with('status', 'Adjustment submitted for approval.');
    }

    public function approveAdjustment(Request $request, FinancialAdjustment $financialAdjustment): RedirectResponse
    {
        $this->finance->approveAdjustment($request->user(), $financialAdjustment);

        return back()->with('status', 'Adjustment approved and recorded in the ledger.');
    }

    public function reverseAdjustment(Request $request, FinancialAdjustment $financialAdjustment): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'min:3', 'max:1000']]);
        $this->finance->reverseAdjustment($request->user(), $financialAdjustment, $data['reason']);

        return back()->with('status', 'Adjustment reversed with an auditable ledger entry.');
    }
}
