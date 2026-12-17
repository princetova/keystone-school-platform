<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('can_manage_fee_structures')->default(false);
            $table->boolean('can_review_fee_structures')->default(false);
            $table->boolean('can_issue_invoices')->default(false);
            $table->boolean('can_manage_financial_adjustments')->default(false);
            $table->boolean('can_record_payments')->default(false);
            $table->boolean('can_verify_payments')->default(false);
            $table->boolean('can_view_finance_reports')->default(false);
        });

        Schema::create('fee_structures', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_session_id')->constrained()->restrictOnDelete();
            $table->foreignId('school_term_id')->constrained()->restrictOnDelete();
            $table->foreignId('school_grade_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('category', 80);
            $table->string('description', 180)->nullable();
            $table->unsignedBigInteger('amount_minor');
            $table->char('currency', 3)->default('NGN');
            $table->date('effective_from');
            $table->date('effective_until')->nullable();
            $table->string('state', 24)->default('draft');
            $table->text('review_feedback')->nullable();
            $table->foreignId('created_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('submitted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('activated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('superseded_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->index(['academic_session_id', 'school_term_id', 'school_grade_id'], 'fee_structures_academic_session_id_school_ter_cc1d7d7db2');
            $table->index(['state', 'effective_from']);
        });

        Schema::create('fee_structure_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('fee_structure_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->string('from_state', 24)->nullable();
            $table->string('to_state', 24)->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at');
            $table->index(['fee_structure_id', 'created_at']);
        });

        Schema::create('fee_invoices', function (Blueprint $table): void {
            $table->id();
            $table->string('invoice_number', 40)->unique();
            $table->foreignId('student_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_session_id')->constrained()->restrictOnDelete();
            $table->foreignId('school_term_id')->constrained()->restrictOnDelete();
            $table->char('currency', 3)->default('NGN');
            $table->unsignedBigInteger('total_minor');
            $table->string('state', 24)->default('draft');
            $table->date('due_date')->nullable();
            $table->string('idempotency_key', 120)->nullable()->unique();
            $table->foreignId('created_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('issued_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('voided_at')->nullable();
            $table->text('void_reason')->nullable();
            $table->timestamps();
            $table->index(['student_record_id', 'academic_session_id', 'school_term_id'], 'fee_invoices_student_record_id_academic_sessi_b6ab6567c1');
        });

        Schema::create('fee_invoice_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('fee_invoice_id')->constrained('fee_invoices')->cascadeOnDelete();
            $table->foreignId('fee_structure_id')->nullable()->constrained()->nullOnDelete();
            $table->string('category', 80);
            $table->string('description', 180)->nullable();
            $table->unsignedBigInteger('amount_minor');
            $table->char('currency', 3)->default('NGN');
            $table->timestamps();
            $table->unique(['fee_invoice_id', 'fee_structure_id']);
        });

        Schema::create('financial_adjustments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('fee_invoice_id')->constrained('fee_invoices')->restrictOnDelete();
            $table->string('kind', 24);
            $table->unsignedBigInteger('amount_minor');
            $table->char('currency', 3)->default('NGN');
            $table->string('state', 24)->default('pending');
            $table->text('reason');
            $table->foreignId('requested_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('reversed_at')->nullable();
            $table->timestamps();
            $table->index(['fee_invoice_id', 'state']);
        });

        Schema::create('fee_payments', function (Blueprint $table): void {
            $table->id();
            $table->string('payment_reference', 50)->unique();
            $table->foreignId('student_record_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('amount_minor');
            $table->char('currency', 3)->default('NGN');
            $table->date('payment_date');
            $table->string('method', 40);
            $table->string('external_reference', 120)->nullable();
            $table->string('evidence_reference', 255)->nullable();
            $table->string('state', 28)->default('pending_verification');
            $table->string('idempotency_key', 120)->nullable()->unique();
            $table->foreignId('recorded_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->text('decision_reason')->nullable();
            $table->timestamp('reversed_at')->nullable();
            $table->timestamps();
            $table->index(['student_record_id', 'state']);
        });

        Schema::create('fee_payment_allocations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('fee_payment_id')->constrained('fee_payments')->restrictOnDelete();
            $table->foreignId('fee_invoice_id')->constrained('fee_invoices')->restrictOnDelete();
            $table->unsignedBigInteger('amount_minor');
            $table->foreignId('allocated_by_user_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at');
            $table->unique(['fee_payment_id', 'fee_invoice_id']);
            $table->index(['fee_invoice_id', 'created_at']);
        });

        Schema::create('financial_ledger_entries', function (Blueprint $table): void {
            $table->id();
            $table->string('entry_key', 180)->unique();
            $table->foreignId('student_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('fee_invoice_id')->nullable()->constrained('fee_invoices')->nullOnDelete();
            $table->foreignId('fee_payment_id')->nullable()->constrained('fee_payments')->nullOnDelete();
            $table->foreignId('financial_adjustment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('entry_type', 24);
            $table->bigInteger('signed_minor');
            $table->char('currency', 3)->default('NGN');
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at');
            $table->index(['student_record_id', 'created_at']);
        });

        Schema::create('fee_financial_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_record_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('fee_invoice_id')->nullable()->constrained('fee_invoices')->nullOnDelete();
            $table->foreignId('fee_payment_id')->nullable()->constrained('fee_payments')->nullOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->json('context')->nullable();
            $table->timestamp('created_at');
            $table->index(['student_record_id', 'created_at']);
        });

        Schema::create('fee_receipts', function (Blueprint $table): void {
            $table->id();
            $table->string('receipt_number', 50)->unique();
            $table->foreignId('fee_payment_id')->unique()->constrained('fee_payments')->restrictOnDelete();
            $table->foreignId('issued_by_user_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('issued_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_receipts');
        Schema::dropIfExists('fee_financial_events');
        Schema::dropIfExists('financial_ledger_entries');
        Schema::dropIfExists('fee_payment_allocations');
        Schema::dropIfExists('fee_payments');
        Schema::dropIfExists('financial_adjustments');
        Schema::dropIfExists('fee_invoice_items');
        Schema::dropIfExists('fee_invoices');
        Schema::dropIfExists('fee_structure_events');
        Schema::dropIfExists('fee_structures');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'can_manage_fee_structures', 'can_review_fee_structures', 'can_issue_invoices',
                'can_manage_financial_adjustments', 'can_record_payments', 'can_verify_payments',
                'can_view_finance_reports',
            ]);
        });
    }
};
