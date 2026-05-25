<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name');
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('tax_office')->nullable();
            $table->string('tax_number')->nullable();
            $table->decimal('default_dues_amount', 12, 2)->default(0);
            $table->string('currency', 3)->default('TRY');
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('blocks', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name');
            $table->string('type', 32);
            $table->foreignId('unit_id')->nullable();
            $table->boolean('is_system')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('block_id')->constrained()->cascadeOnDelete();
            $table->foreignId('account_id')->nullable()->constrained('accounts')->nullOnDelete();
            $table->string('door_no', 16);
            $table->unsignedTinyInteger('floor')->nullable();
            $table->decimal('gross_m2', 8, 2)->nullable();
            $table->decimal('net_m2', 8, 2)->nullable();
            $table->decimal('share_ratio', 8, 4)->default(1);
            $table->string('status', 16)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['block_id', 'door_no']);
        });

        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable();
            $table->string('phone', 32)->nullable();
            $table->string('national_id', 16)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('unit_residents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('resident_id')->constrained()->cascadeOnDelete();
            $table->string('role', 16)->default('owner');
            $table->boolean('is_primary')->default(false);
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ledger_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('number', 32)->unique();
            $table->date('transaction_date');
            $table->string('type', 32);
            $table->string('description')->nullable();
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 16)->default('posted');
            $table->timestamps();
            $table->index(['reference_type', 'reference_id']);
        });

        Schema::create('ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ledger_transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('account_id')->constrained();
            $table->string('side', 8);
            $table->decimal('amount', 15, 2);
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('charge_runs', function (Blueprint $table) {
            $table->id();
            $table->string('type', 16);
            $table->unsignedSmallInteger('period_year');
            $table->unsignedTinyInteger('period_month');
            $table->string('title');
            $table->date('run_date');
            $table->date('due_date');
            $table->string('status', 16)->default('draft');
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('charge_run_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('charge_run_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained();
            $table->foreignId('account_id')->constrained();
            $table->string('description')->nullable();
            $table->decimal('amount', 15, 2);
            $table->foreignId('ledger_transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('number', 32)->unique();
            $table->date('payment_date');
            $table->foreignId('unit_id')->constrained();
            $table->foreignId('resident_id')->nullable()->constrained()->nullOnDelete();
            $table->string('payer_name')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('method', 16)->default('cash');
            $table->string('bank_reference')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('ledger_transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('charge_run_line_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('account_id')->constrained();
            $table->decimal('amount', 15, 2);
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 16)->unique();
            $table->string('name');
            $table->foreignId('parent_id')->nullable()->constrained('expense_categories')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('site_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_category_id')->constrained();
            $table->date('expense_date');
            $table->string('vendor')->nullable();
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->string('invoice_no')->nullable();
            $table->foreignId('ledger_transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->string('payment_method', 16)->nullable();
            $table->timestamps();
        });

        Schema::create('heating_periods', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month_from');
            $table->unsignedTinyInteger('month_to');
            $table->string('label');
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->decimal('unit_price', 12, 4)->nullable();
            $table->string('distribution_method', 32)->default('share_ratio');
            $table->string('status', 16)->default('draft');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('heating_unit_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('heating_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained();
            $table->decimal('previous_index', 12, 2)->default(0);
            $table->decimal('current_index', 12, 2)->default(0);
            $table->decimal('consumption', 12, 2)->default(0);
            $table->decimal('share_amount', 15, 2)->default(0);
            $table->timestamps();
            $table->unique(['heating_period_id', 'unit_id']);
        });

        Schema::create('expense_bills', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('bill_date');
            $table->date('due_date')->nullable();
            $table->foreignId('expense_category_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('total_amount', 15, 2);
            $table->string('distribution_method', 32)->default('equal');
            $table->string('status', 16)->default('draft');
            $table->foreignId('charge_run_id')->nullable()->constrained()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications_outbox', function (Blueprint $table) {
            $table->id();
            $table->string('channel', 32);
            $table->string('recipient');
            $table->string('subject')->nullable();
            $table->json('payload')->nullable();
            $table->string('status', 16)->default('pending');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications_outbox');
        Schema::dropIfExists('expense_bills');
        Schema::dropIfExists('heating_unit_readings');
        Schema::dropIfExists('heating_periods');
        Schema::dropIfExists('site_expenses');
        Schema::dropIfExists('expense_categories');
        Schema::dropIfExists('payment_allocations');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('charge_run_lines');
        Schema::dropIfExists('charge_runs');
        Schema::dropIfExists('ledger_entries');
        Schema::dropIfExists('ledger_transactions');
        Schema::dropIfExists('unit_residents');
        Schema::dropIfExists('residents');
        Schema::dropIfExists('units');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('blocks');
        Schema::dropIfExists('site_settings');
    }
};
