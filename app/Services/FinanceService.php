<?php

namespace App\Services;

use App\Models\FeeFinancialEvent;
use App\Models\FeeInvoice;
use App\Models\FeeInvoiceItem;
use App\Models\FeePayment;
use App\Models\FeePaymentAllocation;
use App\Models\FeeReceipt;
use App\Models\FeeStructure;
use App\Models\FeeStructureEvent;
use App\Models\FinancialAdjustment;
use App\Models\FinancialLedgerEntry;
use App\Models\GuardianStudentLink;
use App\Models\StudentRecord;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class FinanceService
{
    public const CURRENCY = 'NGN';

    /** @param array<string,mixed> $data */
    public function createFeeStructure(User $actor, array $data): FeeStructure
    {
        abort_unless($actor->can_manage_fee_structures, 403);
        $this->assertMinorAmount($data['amount_minor'] ?? null);

        return DB::transaction(function () use ($actor, $data): FeeStructure {
            $structure = FeeStructure::query()->create([
                'academic_session_id' => $data['academic_session_id'], 'school_term_id' => $data['school_term_id'], 'school_grade_id' => $data['school_grade_id'] ?? null,
                'category' => trim((string) $data['category']), 'description' => filled($data['description'] ?? null) ? trim((string) $data['description']) : null,
                'amount_minor' => (int) $data['amount_minor'], 'currency' => self::CURRENCY, 'effective_from' => $data['effective_from'], 'effective_until' => $data['effective_until'] ?? null,
                'state' => FeeStructure::STATE_DRAFT, 'created_by_user_id' => $actor->id,
            ]);
            $this->structureEvent($structure, $actor, 'created', null, FeeStructure::STATE_DRAFT);

            return $structure;
        });
    }

    public function transitionFeeStructure(User $actor, FeeStructure $structure, string $to, ?string $feedback = null): FeeStructure
    {
        $allowed = [FeeStructure::STATE_SUBMITTED, FeeStructure::STATE_APPROVED, FeeStructure::STATE_ACTIVE, FeeStructure::STATE_RETURNED, FeeStructure::STATE_SUPERSEDED, FeeStructure::STATE_ARCHIVED];
        abort_unless(in_array($to, $allowed, true), 422);

        return DB::transaction(function () use ($actor, $structure, $to, $feedback): FeeStructure {
            $current = FeeStructure::query()->lockForUpdate()->findOrFail($structure->id);
            $from = $current->state;
            if ($to === FeeStructure::STATE_SUBMITTED) {
                abort_unless($actor->can_manage_fee_structures && in_array($from, [FeeStructure::STATE_DRAFT, FeeStructure::STATE_RETURNED], true), 403);
            }
            if ($to === FeeStructure::STATE_APPROVED) {
                abort_unless($actor->can_review_fee_structures && $from === FeeStructure::STATE_SUBMITTED, 403);
            }
            if ($to === FeeStructure::STATE_ACTIVE) {
                abort_unless($actor->can_manage_fee_structures && $from === FeeStructure::STATE_APPROVED, 403);
            }
            if ($to === FeeStructure::STATE_RETURNED) {
                abort_unless($actor->can_review_fee_structures && in_array($from, [FeeStructure::STATE_SUBMITTED, FeeStructure::STATE_APPROVED], true), 403);
            }
            if (in_array($to, [FeeStructure::STATE_SUPERSEDED, FeeStructure::STATE_ARCHIVED], true)) {
                abort_unless($actor->can_manage_fee_structures && in_array($from, [FeeStructure::STATE_ACTIVE, FeeStructure::STATE_APPROVED], true), 403);
            }
            $current->state = $to;
            $current->review_feedback = $feedback;
            if ($to === FeeStructure::STATE_SUBMITTED) {
                $current->submitted_by_user_id = $actor->id;
                $current->submitted_at = now();
            }
            if ($to === FeeStructure::STATE_APPROVED) {
                $current->approved_by_user_id = $actor->id;
                $current->approved_at = now();
            }
            if ($to === FeeStructure::STATE_ACTIVE) {
                $current->activated_by_user_id = $actor->id;
                $current->activated_at = now();
            }
            if ($to === FeeStructure::STATE_SUPERSEDED) {
                $current->superseded_at = now();
            }
            if ($to === FeeStructure::STATE_ARCHIVED) {
                $current->archived_at = now();
            }
            $current->save();
            $this->structureEvent($current, $actor, 'state_changed', $from, $to, $feedback === null ? null : ['feedback' => $feedback]);

            return $current->fresh();
        });
    }

    /** @param array<string,mixed> $data */
    public function issueInvoice(User $actor, array $data): FeeInvoice
    {
        abort_unless($actor->can_issue_invoices, 403);
        $student = StudentRecord::query()->findOrFail((int) $data['student_record_id']);
        abort_unless(StudentRecord::query()->whereKey($student->id)->whereHas('enrollments', fn ($q) => $q->where('academic_session_id', $data['academic_session_id'])->where('current_marker', 1)->where('status', 'enrolled'))->exists(), 422, 'The student is not currently enrolled in that academic session.');

        return DB::transaction(function () use ($actor, $data, $student): FeeInvoice {
            $key = filled($data['idempotency_key'] ?? null) ? trim((string) $data['idempotency_key']) : null;
            if ($key !== null) {
                $existing = FeeInvoice::query()->where('idempotency_key', $key)->first();
                if ($existing !== null) {
                    return $existing->load('items');
                }
            }
            $duplicate = FeeInvoice::query()->where('student_record_id', $student->id)->where('academic_session_id', $data['academic_session_id'])->where('school_term_id', $data['school_term_id'])->where('state', FeeInvoice::STATE_ISSUED)->lockForUpdate()->first();
            if ($duplicate !== null) {
                throw ValidationException::withMessages(['invoice' => 'An issued invoice already exists for this student, session and term.']);
            }
            $enrollmentGradeId = $student->enrollments()->where('academic_session_id', $data['academic_session_id'])->where('current_marker', 1)->value('school_grade_id');
            $structures = FeeStructure::query()->whereIn('id', array_map('intval', $data['fee_structure_ids']))->where('academic_session_id', $data['academic_session_id'])->where('school_term_id', $data['school_term_id'])->where('state', FeeStructure::STATE_ACTIVE)->lockForUpdate()->get();
            if ($structures->count() !== count(array_unique(array_map('intval', $data['fee_structure_ids'])))) {
                throw ValidationException::withMessages(['fee_structure_ids' => 'Every selected fee structure must be active for the same session and term.']);
            }
            if ($structures->contains(fn (FeeStructure $structure): bool => $structure->school_grade_id !== null && $structure->school_grade_id !== $enrollmentGradeId)) {
                throw ValidationException::withMessages(['fee_structure_ids' => 'A fee structure does not apply to the student’s current verified grade.']);
            }
            $total = (int) $structures->sum('amount_minor');
            $invoice = FeeInvoice::query()->create(['invoice_number' => 'KS-INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)), 'student_record_id' => $student->id, 'academic_session_id' => $data['academic_session_id'], 'school_term_id' => $data['school_term_id'], 'currency' => self::CURRENCY, 'total_minor' => $total, 'state' => FeeInvoice::STATE_ISSUED, 'due_date' => $data['due_date'] ?? null, 'idempotency_key' => $key, 'created_by_user_id' => $actor->id, 'issued_by_user_id' => $actor->id, 'issued_at' => now()]);
            foreach ($structures as $structure) {
                FeeInvoiceItem::query()->create(['fee_invoice_id' => $invoice->id, 'fee_structure_id' => $structure->id, 'category' => $structure->category, 'description' => $structure->description, 'amount_minor' => $structure->amount_minor, 'currency' => self::CURRENCY]);
            }
            $this->ledger($invoice->student_record_id, $invoice->id, null, null, 'charge', $total, 'invoice:'.$invoice->id, $actor->id);
            $this->financialEvent($actor, 'invoice_issued', $student->id, $invoice->id, null, ['total_minor' => $total]);

            return $invoice->load('items');
        });
    }

    /** @param array<string,mixed> $data */
    public function requestAdjustment(User $actor, FeeInvoice $invoice, array $data): FinancialAdjustment
    {
        abort_unless($actor->can_manage_financial_adjustments, 403);
        $this->assertMinorAmount($data['amount_minor'] ?? null);

        return FinancialAdjustment::query()->create(['fee_invoice_id' => $invoice->id, 'kind' => $data['kind'], 'amount_minor' => (int) $data['amount_minor'], 'currency' => self::CURRENCY, 'reason' => trim((string) $data['reason']), 'requested_by_user_id' => $actor->id]);
    }

    public function approveAdjustment(User $actor, FinancialAdjustment $adjustment): FinancialAdjustment
    {
        abort_unless($actor->can_manage_financial_adjustments, 403);

        return DB::transaction(function () use ($actor, $adjustment): FinancialAdjustment {
            $item = FinancialAdjustment::query()->lockForUpdate()->findOrFail($adjustment->id);
            abort_unless($item->state === FinancialAdjustment::STATE_PENDING, 422);
            abort_unless($item->requested_by_user_id !== $actor->id, 403, 'A financial adjustment must be approved by a different authorized user.');
            $item->update(['state' => FinancialAdjustment::STATE_APPROVED, 'approved_by_user_id' => $actor->id, 'approved_at' => now()]);
            $signed = in_array($item->kind, ['discount', 'credit'], true) ? -$item->amount_minor : $item->amount_minor;
            $this->ledger($item->invoice->student_record_id, $item->fee_invoice_id, null, $item->id, 'adjustment', $signed, 'adjustment:'.$item->id, $actor->id);
            $this->financialEvent($actor, 'adjustment_approved', $item->invoice->student_record_id, $item->fee_invoice_id, null, ['amount_minor' => $item->amount_minor, 'kind' => $item->kind]);

            return $item->fresh();
        });
    }

    /** @param array<string,mixed> $data */
    public function recordPayment(User $actor, array $data): FeePayment
    {
        abort_unless($actor->can_record_payments, 403);
        $this->assertMinorAmount($data['amount_minor'] ?? null);

        return DB::transaction(function () use ($actor, $data): FeePayment {
            $key = filled($data['idempotency_key'] ?? null) ? trim((string) $data['idempotency_key']) : null;
            if ($key !== null) {
                $existing = FeePayment::query()->where('idempotency_key', $key)->first();
                if ($existing !== null) {
                    return $existing;
                }
            }
            $reference = filled($data['payment_reference'] ?? null) ? trim((string) $data['payment_reference']) : 'KS-PAY-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
            if (FeePayment::query()->where('payment_reference', $reference)->exists()) {
                throw ValidationException::withMessages(['payment_reference' => 'That payment reference has already been recorded.']);
            }
            $payment = FeePayment::query()->create(['payment_reference' => $reference, 'student_record_id' => $data['student_record_id'], 'amount_minor' => (int) $data['amount_minor'], 'currency' => self::CURRENCY, 'payment_date' => $data['payment_date'], 'method' => trim((string) $data['method']), 'external_reference' => $data['external_reference'] ?? null, 'evidence_reference' => $data['evidence_reference'] ?? null, 'idempotency_key' => $key, 'recorded_by_user_id' => $actor->id]);
            $this->financialEvent($actor, 'payment_recorded', $payment->student_record_id, null, $payment->id, ['amount_minor' => $payment->amount_minor]);

            return $payment;
        });
    }

    public function verifyPayment(User $actor, FeePayment $payment, string $state, ?string $reason = null): FeePayment
    {
        abort_unless($actor->can_verify_payments, 403);
        abort_unless(in_array($state, [FeePayment::STATE_VERIFIED, FeePayment::STATE_REJECTED, FeePayment::STATE_INVESTIGATION], true), 422);

        return DB::transaction(function () use ($actor, $payment, $state, $reason): FeePayment {
            $current = FeePayment::query()->lockForUpdate()->findOrFail($payment->id);
            abort_unless($current->state === FeePayment::STATE_PENDING, 422);
            abort_unless($current->recorded_by_user_id !== $actor->id, 403, 'A payment must be verified by a different authorized user.');
            $current->update(['state' => $state, 'verified_by_user_id' => $actor->id, 'verified_at' => now(), 'decision_reason' => $reason]);
            $this->financialEvent($actor, 'payment_'.$state, $current->student_record_id, null, $current->id, ['reason' => $reason]);

            return $current->fresh();
        });
    }

    public function postPayment(User $actor, FeePayment $payment): FeePayment
    {
        abort_unless($actor->can_verify_payments, 403);

        return DB::transaction(function () use ($actor, $payment): FeePayment {
            $current = FeePayment::query()->lockForUpdate()->findOrFail($payment->id);
            if ($current->state === FeePayment::STATE_POSTED) {
                return $current->fresh();
            }
            abort_unless($current->state === FeePayment::STATE_VERIFIED, 422);
            $current->update(['state' => FeePayment::STATE_POSTED, 'posted_at' => now()]);
            $this->ledger($current->student_record_id, null, $current->id, null, 'payment', -$current->amount_minor, 'payment:'.$current->id, $actor->id);
            if (! $current->receipts()->exists()) {
                FeeReceipt::query()->create(['receipt_number' => 'KS-RCP-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)), 'fee_payment_id' => $current->id, 'issued_by_user_id' => $actor->id, 'issued_at' => now()]);
            }
            $this->financialEvent($actor, 'payment_posted', $current->student_record_id, null, $current->id);

            return $current->fresh();
        });
    }

    public function allocatePayment(User $actor, FeePayment $payment, FeeInvoice $invoice, int $amountMinor): FeePaymentAllocation
    {
        abort_unless($actor->can_verify_payments, 403);
        $this->assertMinorAmount($amountMinor);

        return DB::transaction(function () use ($actor, $payment, $invoice, $amountMinor): FeePaymentAllocation {
            $p = FeePayment::query()->lockForUpdate()->findOrFail($payment->id);
            $i = FeeInvoice::query()->lockForUpdate()->findOrFail($invoice->id);
            abort_unless($p->student_record_id === $i->student_record_id && $p->state === FeePayment::STATE_VERIFIED && $i->state === FeeInvoice::STATE_ISSUED, 422);
            $allocated = (int) FeePaymentAllocation::query()->where('fee_payment_id', $p->id)->sum('amount_minor');
            $paid = (int) FeePaymentAllocation::query()->where('fee_invoice_id', $i->id)->whereHas('payment', fn ($q) => $q->whereIn('state', [FeePayment::STATE_VERIFIED, FeePayment::STATE_POSTED]))->sum('amount_minor');
            $invoiceBalance = max(0, $i->total_minor + (int) $i->adjustments()->where('state', FinancialAdjustment::STATE_APPROVED)->sum(DB::raw("CASE WHEN kind IN ('discount','credit') THEN -amount_minor ELSE amount_minor END")) - $paid);
            abort_unless($allocated + $amountMinor <= $p->amount_minor && $amountMinor <= $invoiceBalance, 422);

            return FeePaymentAllocation::query()->create(['fee_payment_id' => $p->id, 'fee_invoice_id' => $i->id, 'amount_minor' => $amountMinor, 'allocated_by_user_id' => $actor->id, 'created_at' => now()]);
        });
    }

    public function reversePayment(User $actor, FeePayment $payment, string $reason): FeePayment
    {
        abort_unless($actor->can_verify_payments, 403);
        abort_unless(trim($reason) !== '', 422);

        return DB::transaction(function () use ($actor, $payment, $reason): FeePayment {
            $current = FeePayment::query()->lockForUpdate()->findOrFail($payment->id);
            if ($current->state === FeePayment::STATE_REVERSED) {
                return $current->fresh();
            }
            abort_unless($current->state === FeePayment::STATE_POSTED, 422);
            abort_unless($current->recorded_by_user_id !== $actor->id, 403, 'A payment reversal must be completed by a different authorized user.');
            $current->update(['state' => FeePayment::STATE_REVERSED, 'reversed_at' => now(), 'decision_reason' => trim($reason)]);
            $this->ledger($current->student_record_id, null, $current->id, null, 'payment_reversal', $current->amount_minor, 'payment:'.$current->id.':reversal', $actor->id);
            $this->financialEvent($actor, 'payment_reversed', $current->student_record_id, null, $current->id, ['reason' => trim($reason)]);

            return $current->fresh();
        });
    }

    public function reverseAdjustment(User $actor, FinancialAdjustment $adjustment, string $reason): FinancialAdjustment
    {
        abort_unless($actor->can_manage_financial_adjustments, 403);
        abort_unless(trim($reason) !== '', 422);

        return DB::transaction(function () use ($actor, $adjustment, $reason): FinancialAdjustment {
            $current = FinancialAdjustment::query()->lockForUpdate()->findOrFail($adjustment->id);
            if ($current->state === FinancialAdjustment::STATE_REVERSED) {
                return $current->fresh();
            }
            abort_unless($current->state === FinancialAdjustment::STATE_APPROVED, 422);
            abort_unless($current->approved_by_user_id !== $actor->id, 403, 'An adjustment reversal must be completed by a different authorized user.');
            $current->update(['state' => FinancialAdjustment::STATE_REVERSED, 'reversed_at' => now(), 'reason' => trim($current->reason).' | Reversed: '.trim($reason)]);
            $signed = in_array($current->kind, ['discount', 'credit'], true) ? $current->amount_minor : -$current->amount_minor;
            $this->ledger($current->invoice->student_record_id, $current->fee_invoice_id, null, $current->id, 'adjustment_reversal', $signed, 'adjustment:'.$current->id.':reversal', $actor->id);
            $this->financialEvent($actor, 'adjustment_reversed', $current->invoice->student_record_id, $current->fee_invoice_id, null, ['reason' => trim($reason)]);

            return $current->fresh();
        });
    }

    /** @return array<string,mixed> */
    public function balance(StudentRecord $student): array
    {
        $ledger = (int) FinancialLedgerEntry::query()->where('student_record_id', $student->id)->sum('signed_minor');

        return ['student' => ['id' => $student->id, 'name' => trim(($student->first_name ?? $student->name).' '.($student->last_name ?? '')), 'registration_number' => $student->registration_number], 'ledger_minor' => $ledger, 'outstanding_minor' => max(0, $ledger), 'credit_minor' => max(0, -$ledger)];
    }

    public function canParentView(User $parent, StudentRecord $student): bool
    {
        return $parent->hasVerifiedEmail() && GuardianStudentLink::query()->where('student_record_id', $student->id)->whereNull('revoked_at')->whereHas('guardianRecord', fn ($q) => $q->where('user_id', $parent->id)->whereNotNull('activated_at'))->exists();
    }

    private function assertMinorAmount(mixed $value): void
    {
        if (! is_int($value) && ! (is_string($value) && preg_match('/^\d+$/', $value) === 1)) {
            throw ValidationException::withMessages(['amount_minor' => 'Enter a non-negative integer amount in kobo.']);
        }
        if ((int) $value < 1) {
            throw ValidationException::withMessages(['amount_minor' => 'The amount must be greater than zero.']);
        }
    }

    /** @param array<string,mixed>|null $context */
    private function structureEvent(FeeStructure $structure, User $actor, string $action, ?string $from, ?string $to, ?array $context = null): void
    {
        FeeStructureEvent::query()->create(['fee_structure_id' => $structure->id, 'actor_user_id' => $actor->id, 'action' => $action, 'from_state' => $from, 'to_state' => $to, 'context' => $context, 'created_at' => now()]);
    }

    private function ledger(int $studentId, ?int $invoiceId, ?int $paymentId, ?int $adjustmentId, string $type, int $signedMinor, string $key, int $actorId): void
    {
        FinancialLedgerEntry::query()->firstOrCreate(['entry_key' => $key], ['student_record_id' => $studentId, 'fee_invoice_id' => $invoiceId, 'fee_payment_id' => $paymentId, 'financial_adjustment_id' => $adjustmentId, 'entry_type' => $type, 'signed_minor' => $signedMinor, 'currency' => self::CURRENCY, 'created_by_user_id' => $actorId, 'created_at' => now()]);
    }

    /** @param array<string,mixed>|null $context */
    private function financialEvent(User $actor, string $action, ?int $studentId, ?int $invoiceId, ?int $paymentId, ?array $context = null): void
    {
        FeeFinancialEvent::query()->create(['student_record_id' => $studentId, 'fee_invoice_id' => $invoiceId, 'fee_payment_id' => $paymentId, 'actor_user_id' => $actor->id, 'action' => $action, 'context' => $context, 'created_at' => now()]);
    }
}
