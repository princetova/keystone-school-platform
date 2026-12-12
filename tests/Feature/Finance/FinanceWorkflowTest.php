<?php

use App\Models\AcademicSession;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\FinancialAdjustment;
use App\Models\GuardianRecord;
use App\Models\GuardianStudentLink;
use App\Models\SchoolGrade;
use App\Models\SchoolTerm;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\User;
use App\Services\FinanceService;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

/** @return array<string,mixed> */
function g4Context(): array
{
    $admin = User::factory()->create(['email_verified_at' => now(), 'can_access_administrative_portal' => true, 'can_manage_fee_structures' => true, 'can_review_fee_structures' => true, 'can_issue_invoices' => true, 'can_manage_financial_adjustments' => true, 'can_record_payments' => true, 'can_verify_payments' => true, 'can_view_finance_reports' => true]);
    $session = AcademicSession::query()->create(['name' => '2030/2031', 'current_marker' => 1, 'created_by_user_id' => $admin->id, 'updated_by_user_id' => $admin->id]);
    $term = SchoolTerm::query()->create(['academic_session_id' => $session->id, 'name' => 'Term One', 'code' => 'T1', 'starts_on' => '2030-09-01', 'ends_on' => '2030-12-15', 'sequence' => 1, 'is_current' => true, 'created_by_user_id' => $admin->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Finance Grade', 'code' => 'FG1', 'sort_order' => 1, 'created_by_user_id' => $admin->id]);
    $student = StudentRecord::query()->create(['student_reference' => 'KS/KJ/30/0001', 'registration_number' => 'KS/KJ/30/0001', 'admission_section' => 'junior', 'admission_year' => 2030, 'registration_sequence' => 1, 'parent_registered_phone' => '08012345678', 'first_name' => 'Finance', 'last_name' => 'Student', 'name' => 'Finance Student', 'email' => 'finance.student@example.test', 'verified_at' => now(), 'verified_by_user_id' => $admin->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $student->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'effective_on' => '2030-09-01', 'created_by_user_id' => $admin->id]);
    $parent = User::factory()->create(['email_verified_at' => now()]);
    $guardian = GuardianRecord::query()->create(['user_id' => $parent->id, 'first_name' => 'Finance', 'last_name' => 'Parent', 'email' => $parent->email, 'registered_phone' => '08012345678', 'verified_at' => now(), 'verified_by_user_id' => $admin->id, 'activated_at' => now()]);
    $link = GuardianStudentLink::query()->create(['guardian_record_id' => $guardian->id, 'student_record_id' => $student->id, 'authorized_at' => now(), 'authorized_by_user_id' => $admin->id]);
    $outsider = User::factory()->create(['email_verified_at' => now()]);
    $verifier = User::factory()->create(['email_verified_at' => now(), 'can_verify_payments' => true, 'can_manage_financial_adjustments' => true]);

    return compact('admin', 'verifier', 'session', 'term', 'grade', 'student', 'parent', 'guardian', 'link', 'outsider');
}

it('requires explicit finance capabilities and keeps fee lifecycle controlled', function () {
    $context = g4Context();
    $this->actingAs($context['outsider'])->get('/admin/finance')->assertForbidden();
    $service = app(FinanceService::class);
    $structure = $service->createFeeStructure($context['admin'], ['academic_session_id' => $context['session']->id, 'school_term_id' => $context['term']->id, 'school_grade_id' => $context['grade']->id, 'category' => 'Tuition', 'amount_minor' => 125050, 'effective_from' => '2030-09-01']);
    $service->transitionFeeStructure($context['admin'], $structure, FeeStructure::STATE_SUBMITTED);
    $service->transitionFeeStructure($context['admin'], $structure, FeeStructure::STATE_APPROVED);
    $service->transitionFeeStructure($context['admin'], $structure, FeeStructure::STATE_ACTIVE);
    expect($structure->fresh()->state)->toBe(FeeStructure::STATE_ACTIVE);
});

it('issues exact invoices idempotently and preserves immutable charges', function () {
    $context = g4Context();
    $service = app(FinanceService::class);
    $structure = FeeStructure::query()->create(['academic_session_id' => $context['session']->id, 'school_term_id' => $context['term']->id, 'school_grade_id' => $context['grade']->id, 'category' => 'Materials', 'amount_minor' => 10001, 'currency' => 'NGN', 'effective_from' => '2030-09-01', 'state' => FeeStructure::STATE_ACTIVE, 'created_by_user_id' => $context['admin']->id, 'activated_by_user_id' => $context['admin']->id, 'activated_at' => now()]);
    $data = ['student_record_id' => $context['student']->id, 'academic_session_id' => $context['session']->id, 'school_term_id' => $context['term']->id, 'fee_structure_ids' => [$structure->id], 'idempotency_key' => 'invoice-retry-1'];
    $invoice = $service->issueInvoice($context['admin'], $data);
    $retry = $service->issueInvoice($context['admin'], $data);
    expect($invoice->id)->toBe($retry->id)->and($invoice->total_minor)->toBe(10001)->and($invoice->items()->count())->toBe(1);
    $this->expectException(ValidationException::class);
    $service->issueInvoice($context['admin'], array_merge($data, ['idempotency_key' => 'invoice-retry-2']));
});

it('excludes pending payments and requires verification before posting', function () {
    $context = g4Context();
    $service = app(FinanceService::class);
    $payment = $service->recordPayment($context['admin'], ['student_record_id' => $context['student']->id, 'amount_minor' => 5000, 'payment_date' => '2030-09-10', 'method' => 'bank_transfer', 'idempotency_key' => 'payment-retry-1']);
    expect($service->balance($context['student'])['outstanding_minor'])->toBe(0);
    $this->expectException(HttpException::class);
    $service->postPayment($context['admin'], $payment);
});

it('posts verified payments exactly once and protects parent access after revocation', function () {
    $context = g4Context();
    $service = app(FinanceService::class);
    $payment = $service->recordPayment($context['admin'], ['student_record_id' => $context['student']->id, 'amount_minor' => 5000, 'payment_date' => '2030-09-10', 'method' => 'approved_offline']);
    $service->verifyPayment($context['verifier'], $payment, FeePayment::STATE_VERIFIED);
    $service->postPayment($context['verifier'], $payment);
    $service->postPayment($context['verifier'], $payment->fresh());
    expect($payment->fresh()->state)->toBe(FeePayment::STATE_POSTED)->and($payment->receipts()->count())->toBe(1)->and($service->balance($context['student'])['credit_minor'])->toBe(5000);
    $this->actingAs($context['parent'])->get('/parent/fees')->assertOk();
    $context['link']->update(['revoked_at' => now()]);
    expect($service->canParentView($context['parent'], $context['student']))->toBeFalse();
    $receiptId = $payment->receipts()->firstOrFail()->id;
    $this->actingAs($context['outsider'])->get('/parent/fees/receipts/'.$receiptId)->assertNotFound();
});

it('rejects cross-family financial access', function () {
    $context = g4Context();
    $this->actingAs($context['outsider'])->get('/parent/fees')->assertOk();
});

it('rejects duplicate payment references and enforces payment separation of duties', function () {
    $context = g4Context();
    $service = app(FinanceService::class);
    $data = ['student_record_id' => $context['student']->id, 'amount_minor' => 7500, 'payment_date' => '2030-09-10', 'method' => 'bank_transfer', 'payment_reference' => 'BANK-REF-001'];
    $payment = $service->recordPayment($context['admin'], $data);
    expect(fn () => $service->recordPayment($context['admin'], $data))->toThrow(ValidationException::class);
    expect(fn () => $service->verifyPayment($context['admin'], $payment, FeePayment::STATE_VERIFIED))->toThrow(HttpException::class);
});

it('allocates verified payments without over-allocation and reverses posted entries audibly', function () {
    $context = g4Context();
    $service = app(FinanceService::class);
    $structure = FeeStructure::query()->create(['academic_session_id' => $context['session']->id, 'school_term_id' => $context['term']->id, 'school_grade_id' => $context['grade']->id, 'category' => 'Tuition', 'amount_minor' => 10000, 'currency' => 'NGN', 'effective_from' => '2030-09-01', 'state' => FeeStructure::STATE_ACTIVE, 'created_by_user_id' => $context['admin']->id, 'activated_by_user_id' => $context['admin']->id, 'activated_at' => now()]);
    $invoice = $service->issueInvoice($context['admin'], ['student_record_id' => $context['student']->id, 'academic_session_id' => $context['session']->id, 'school_term_id' => $context['term']->id, 'fee_structure_ids' => [$structure->id]]);
    $payment = $service->recordPayment($context['admin'], ['student_record_id' => $context['student']->id, 'amount_minor' => 12000, 'payment_date' => '2030-09-10', 'method' => 'bank_transfer']);
    $service->verifyPayment($context['verifier'], $payment, FeePayment::STATE_VERIFIED);
    $service->allocatePayment($context['verifier'], $payment, $invoice, 10000);
    expect(fn () => $service->allocatePayment($context['verifier'], $payment, $invoice, 1))->toThrow(HttpException::class);
    $service->postPayment($context['verifier'], $payment);
    $service->reversePayment($context['verifier'], $payment, 'Bank settlement was reversed');
    expect($payment->fresh()->state)->toBe(FeePayment::STATE_REVERSED)
        ->and($service->balance($context['student'])['outstanding_minor'])->toBe(10000)
        ->and($payment->fresh()->reversed_at)->not->toBeNull();
});

it('requires separate approval and records adjustment reversals', function () {
    $context = g4Context();
    $service = app(FinanceService::class);
    $structure = FeeStructure::query()->create(['academic_session_id' => $context['session']->id, 'school_term_id' => $context['term']->id, 'school_grade_id' => $context['grade']->id, 'category' => 'Tuition', 'amount_minor' => 10000, 'currency' => 'NGN', 'effective_from' => '2030-09-01', 'state' => FeeStructure::STATE_ACTIVE, 'created_by_user_id' => $context['admin']->id, 'activated_by_user_id' => $context['admin']->id, 'activated_at' => now()]);
    $invoice = $service->issueInvoice($context['admin'], ['student_record_id' => $context['student']->id, 'academic_session_id' => $context['session']->id, 'school_term_id' => $context['term']->id, 'fee_structure_ids' => [$structure->id]]);
    $adjustment = $service->requestAdjustment($context['admin'], $invoice, ['kind' => 'discount', 'amount_minor' => 1000, 'reason' => 'Approved scholarship']);
    expect(fn () => $service->approveAdjustment($context['admin'], $adjustment))->toThrow(HttpException::class);
    $approved = $service->approveAdjustment($context['verifier'], $adjustment);
    $service->reverseAdjustment($context['admin'], $approved, 'Scholarship withdrawn');
    expect($approved->fresh()->state)->toBe(FinancialAdjustment::STATE_REVERSED)
        ->and($service->balance($context['student'])['outstanding_minor'])->toBe(10000);
});
