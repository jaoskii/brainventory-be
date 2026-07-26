<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('accounts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedInteger('parent_id')->nullable();
            $table->string('code', 30)->unique();
            $table->string('name', 120);
            $table->enum('type', ['asset', 'liability', 'equity', 'revenue', 'expense']);
            $table->enum('normal_side', ['debit', 'credit']);
            $table->boolean('is_postable')->default(true);
            $table->boolean('is_active')->default(true);

            $table->foreign('parent_id', 'fk_acct_parent')->references('id')->on('accounts');
        });

        // closed_by references brainventory_core.users.id — no cross-database FK; enforce in app layer.
        Schema::connection('tenant')->create('accounting_periods', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedSmallInteger('fiscal_year');
            $table->unsignedTinyInteger('period_no');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['open', 'closed', 'locked'])->default('open');
            $table->timestamp('closed_at')->nullable();
            $table->unsignedBigInteger('closed_by')->nullable();

            $table->unique(['fiscal_year', 'period_no'], 'uq_period');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('accounting_periods');
        Schema::connection('tenant')->dropIfExists('accounts');
    }
};
