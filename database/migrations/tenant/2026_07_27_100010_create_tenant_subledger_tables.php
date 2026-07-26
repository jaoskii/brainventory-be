<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('ledger_entries', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->enum('ledger', ['ar', 'ap']);
            $table->unsignedInteger('party_id');
            $table->unsignedBigInteger('document_id');
            $table->date('entry_date');
            $table->date('due_date')->nullable();
            $table->decimal('amount', 19, 6);
            $table->decimal('applied', 19, 6)->default(0);
            $table->char('currency_code', 3)->default('PHP');

            $table->index(['ledger', 'party_id', 'due_date'], 'ix_le_open');
            $table->foreign('party_id', 'fk_le_party')->references('id')->on('parties');
            $table->foreign('document_id', 'fk_le_doc')->references('id')->on('documents');
        });

        Schema::connection('tenant')->create('ledger_applications', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('payment_entry_id');
            $table->unsignedBigInteger('invoice_entry_id');
            $table->decimal('amount', 19, 6);
            $table->timestamp('applied_at')->nullable();

            $table->index('payment_entry_id', 'ix_la_pay');
            $table->index('invoice_entry_id', 'ix_la_inv');
            $table->foreign('payment_entry_id', 'fk_la_pay')->references('id')->on('ledger_entries');
            $table->foreign('invoice_entry_id', 'fk_la_inv')->references('id')->on('ledger_entries');
        });

        Schema::connection('tenant')->create('postdated_checks', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->unsignedInteger('party_id');
            $table->string('bank_name', 120)->nullable();
            $table->string('check_no', 60);
            $table->date('check_date');
            $table->decimal('amount', 19, 6);
            $table->enum('status', ['pending', 'cleared', 'bounced', 'cancelled'])->default('pending');
            $table->date('cleared_at')->nullable();

            $table->index(['status', 'check_date'], 'ix_pdc_status');
            $table->foreign('document_id', 'fk_pdc_doc')->references('id')->on('documents');
            $table->foreign('party_id', 'fk_pdc_party')->references('id')->on('parties');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('postdated_checks');
        Schema::connection('tenant')->dropIfExists('ledger_applications');
        Schema::connection('tenant')->dropIfExists('ledger_entries');
    }
};
