<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'tenant';

    public function up(): void
    {
        // posted_by references brainventory_core.users.id — no cross-database FK; enforce in app layer.
        Schema::connection('tenant')->create('journal_entries', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('document_id')->nullable();
            $table->unsignedInteger('period_id');
            $table->date('entry_date');
            $table->string('memo', 500)->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->unsignedBigInteger('posted_by')->nullable();
            $table->unsignedBigInteger('reversed_by_entry_id')->nullable();

            $table->index('entry_date', 'ix_je_date');
            $table->foreign('document_id', 'fk_je_doc')->references('id')->on('documents');
            $table->foreign('period_id', 'fk_je_period')->references('id')->on('accounting_periods');
            $table->foreign('reversed_by_entry_id', 'fk_je_rev')->references('id')->on('journal_entries');
        });

        Schema::connection('tenant')->create('journal_lines', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('entry_id');
            $table->unsignedInteger('line_no');
            $table->unsignedInteger('account_id');
            $table->unsignedInteger('party_id')->nullable();
            $table->decimal('debit', 19, 6)->default(0);
            $table->decimal('credit', 19, 6)->default(0);
            $table->decimal('base_debit', 19, 6)->default(0);
            $table->decimal('base_credit', 19, 6)->default(0);
            $table->char('currency_code', 3)->default('PHP');
            $table->decimal('fx_rate', 19, 10)->default(1);
            $table->string('tax_code', 20)->nullable();
            $table->string('memo', 500)->nullable();

            $table->unique(['entry_id', 'line_no'], 'uq_jl');
            $table->index('account_id', 'ix_jl_account');
            $table->index('party_id', 'ix_jl_party');
            $table->foreign('entry_id', 'fk_jl_entry')->references('id')->on('journal_entries')->cascadeOnDelete();
            $table->foreign('account_id', 'fk_jl_account')->references('id')->on('accounts');
            $table->foreign('party_id', 'fk_jl_party')->references('id')->on('parties');
        });

        DB::connection('tenant')->statement(
            'ALTER TABLE journal_lines ADD CONSTRAINT chk_jl_side CHECK (debit = 0 OR credit = 0)'
        );
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('journal_lines');
        Schema::connection('tenant')->dropIfExists('journal_entries');
    }
};
