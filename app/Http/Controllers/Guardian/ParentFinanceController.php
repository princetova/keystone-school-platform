<?php

namespace App\Http\Controllers\Guardian;

use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\FeeReceipt;
use App\Models\StudentRecord;
use App\Models\User;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class ParentFinanceController
{
    public function __construct(private readonly FinanceService $finance) {}

    public function index(Request $request): Response
    {
        $parent = $request->user();
        abort_unless($parent instanceof User, 401);
        $students = StudentRecord::query()->whereHas('guardianLinks', fn ($q) => $q->whereNull('revoked_at')->whereHas('guardianRecord', fn ($g) => $g->where('user_id', $parent->id)->whereNotNull('activated_at')))->orderBy('registration_number')->get();
        $selected = $students->firstWhere('id', (int) $request->integer('student')) ?? $students->first();
        if ($selected === null) {
            return Inertia::render('parent/Fees', ['students' => [], 'selected' => null, 'balance' => null, 'invoices' => [], 'payments' => []]);
        }
        $invoices = FeeInvoice::query()->with(['items', 'adjustments' => fn ($q) => $q->where('state', 'approved'), 'allocations.payment'])->where('student_record_id', $selected->id)->where('state', FeeInvoice::STATE_ISSUED)->latest()->get();
        $payments = FeePayment::query()->with('receipts')->where('student_record_id', $selected->id)->whereIn('state', [FeePayment::STATE_VERIFIED, FeePayment::STATE_POSTED])->latest()->get();

        return Inertia::render('parent/Fees', ['students' => $students->map(fn (StudentRecord $student): array => ['id' => $student->id, 'registration_number' => $student->registration_number, 'name' => trim(($student->first_name ?? $student->name).' '.($student->last_name ?? ''))]), 'selected' => ['id' => $selected->id, 'registration_number' => $selected->registration_number, 'name' => trim(($selected->first_name ?? $selected->name).' '.($selected->last_name ?? ''))], 'balance' => $this->finance->balance($selected), 'invoices' => $invoices->map(fn (FeeInvoice $invoice): array => ['id' => $invoice->id, 'invoice_number' => $invoice->invoice_number, 'total_minor' => $invoice->total_minor, 'state' => $invoice->state, 'due_date' => $invoice->due_date?->toDateString(), 'items' => $invoice->items->map(fn ($item): array => ['category' => $item->category, 'amount_minor' => $item->amount_minor])->values(), 'payments' => $invoice->allocations->map(fn ($allocation): array => ['amount_minor' => $allocation->amount_minor, 'state' => $allocation->payment?->state])->values()])->values(), 'payments' => $payments->map(fn (FeePayment $payment): array => ['reference' => $payment->payment_reference, 'amount_minor' => $payment->amount_minor, 'state' => $payment->state, 'payment_date' => $payment->payment_date->toDateString(), 'receipt_url' => $payment->receipts->first()?->id === null ? null : '/parent/fees/receipts/'.$payment->receipts->first()->id])->values()]);
    }

    public function receipt(Request $request, FeeReceipt $feeReceipt): Response
    {
        $parent = $request->user();
        abort_unless($parent instanceof User, 401);
        $payment = $feeReceipt->payment()->with('studentRecord')->firstOrFail();
        abort_unless($payment->state === 'posted' && $this->finance->canParentView($parent, $payment->studentRecord), 404);

        return Inertia::render('parent/FeeReceipt', ['receipt' => ['receipt_number' => $feeReceipt->receipt_number, 'payment_reference' => $payment->payment_reference, 'amount_minor' => $payment->amount_minor, 'payment_date' => $payment->payment_date->toDateString(), 'student' => $payment->studentRecord->registration_number]]);
    }
}
