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
        Schema::connection('tenant')->create('document_types', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedSmallInteger('id', true)->primary();
            $table->string('code', 6)->unique();
            $table->string('name', 80);
            $table->string('module_group', 40);
            $table->boolean('has_stock_lines')->default(false);
            $table->boolean('has_gl_lines')->default(true);
            $table->enum('stock_direction', ['in', 'out', 'transfer', 'none'])->default('none');
            $table->enum('party_role', ['customer', 'supplier', 'agent', 'none'])->default('none');
            $table->string('posting_profile', 80)->nullable();
            $table->boolean('is_opening_balance')->default(false);
            $table->json('config')->nullable();
        });

        Schema::connection('tenant')->create('document_series', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedSmallInteger('document_type_id');
            $table->unsignedInteger('branch_id')->nullable();
            $table->string('prefix', 10)->default('');
            $table->unsignedTinyInteger('pad_length')->default(10);
            $table->unsignedBigInteger('next_number')->default(1);
            $table->boolean('is_default')->default(true);

            $table->unique(['document_type_id', 'branch_id', 'prefix'], 'uq_series');
            $table->foreign('document_type_id', 'fk_ds_type')->references('id')->on('document_types');
            $table->foreign('branch_id', 'fk_ds_branch')->references('id')->on('branches');
        });

        // posted_by, locked_by, voided_by, created_by, updated_by reference brainventory_core.users.id
        // — no cross-database FK; enforce in app layer.
        Schema::connection('tenant')->create('documents', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedSmallInteger('document_type_id');
            $table->unsignedInteger('series_id');
            $table->string('number', 30);
            $table->date('doc_date');
            $table->date('due_date')->nullable();
            $table->enum('status', ['draft', 'locked', 'posted', 'voided'])->default('draft');
            $table->unsignedInteger('party_id')->nullable();
            $table->unsignedInteger('agent_id')->nullable();
            $table->unsignedInteger('branch_id')->nullable();
            $table->unsignedInteger('warehouse_id')->nullable();
            $table->unsignedInteger('terms_id')->nullable();
            $table->char('currency_code', 3)->default('PHP');
            $table->decimal('fx_rate', 19, 10)->default(1);
            $table->string('vat_type', 20)->nullable();
            $table->string('remarks', 1000)->nullable();
            $table->json('party_snapshot')->nullable();
            $table->json('refs')->nullable();
            $table->json('totals')->nullable();
            $table->timestamp('posted_at')->nullable();
            $table->unsignedBigInteger('posted_by')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->unsignedBigInteger('locked_by')->nullable();
            $table->timestamp('voided_at')->nullable();
            $table->unsignedBigInteger('voided_by')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->unique(['document_type_id', 'number'], 'uq_doc_number');
            $table->index(['document_type_id', 'doc_date'], 'ix_doc_type_date');
            $table->index(['party_id', 'doc_date'], 'ix_doc_party_date');
            $table->foreign('document_type_id', 'fk_doc_type')->references('id')->on('document_types');
            $table->foreign('series_id', 'fk_doc_series')->references('id')->on('document_series');
            $table->foreign('party_id', 'fk_doc_party')->references('id')->on('parties');
            $table->foreign('branch_id', 'fk_doc_branch')->references('id')->on('branches');
            $table->foreign('warehouse_id', 'fk_doc_wh')->references('id')->on('warehouses');
            $table->foreign('terms_id', 'fk_doc_terms')->references('id')->on('terms');
        });

        DB::connection('tenant')->statement(
            "ALTER TABLE documents ADD COLUMN is_posted TINYINT(1) AS (status = 'posted') STORED"
        );
        DB::connection('tenant')->statement(
            'CREATE INDEX ix_doc_status ON documents (document_type_id, is_posted, doc_date)'
        );

        Schema::connection('tenant')->create('document_lines', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->unsignedInteger('line_no');
            $table->unsignedInteger('item_id')->nullable();
            $table->string('description', 500)->nullable();
            $table->unsignedInteger('uom_id')->nullable();
            $table->decimal('uom_factor', 19, 10)->default(1);
            $table->decimal('qty', 19, 10)->default(0);
            $table->decimal('unit_price', 19, 6)->default(0);
            $table->json('discounts')->nullable();
            $table->decimal('net_amount', 19, 6)->default(0);
            $table->string('tax_code', 20)->nullable();
            $table->decimal('tax_amount', 19, 6)->default(0);
            $table->unsignedInteger('warehouse_id')->nullable();
            $table->unsignedInteger('location_id')->nullable();
            $table->date('expiry_date')->nullable();
            $table->unsignedBigInteger('source_line_id')->nullable();
            $table->string('remarks', 500)->nullable();

            $table->unique(['document_id', 'line_no'], 'uq_dl');
            $table->index('item_id', 'ix_dl_item');
            $table->foreign('document_id', 'fk_dl_doc')->references('id')->on('documents')->cascadeOnDelete();
            $table->foreign('item_id', 'fk_dl_item')->references('id')->on('items');
            $table->foreign('source_line_id', 'fk_dl_src')->references('id')->on('document_lines');
        });

        // created_by references brainventory_core.users.id — no cross-database FK; enforce in app layer.
        Schema::connection('tenant')->create('document_notes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->text('body');
            $table->timestamp('created_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();

            $table->foreign('document_id', 'fk_dn_doc')->references('id')->on('documents')->cascadeOnDelete();
        });

        // uploaded_by references brainventory_core.users.id — no cross-database FK; enforce in app layer.
        Schema::connection('tenant')->create('document_attachments', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->string('disk_path', 255);
            $table->string('original_name', 255);
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size_bytes')->nullable();
            $table->timestamp('uploaded_at')->nullable();
            $table->unsignedBigInteger('uploaded_by')->nullable();

            $table->foreign('document_id', 'fk_da_doc')->references('id')->on('documents')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('document_attachments');
        Schema::connection('tenant')->dropIfExists('document_notes');
        Schema::connection('tenant')->dropIfExists('document_lines');
        Schema::connection('tenant')->dropIfExists('documents');
        Schema::connection('tenant')->dropIfExists('document_series');
        Schema::connection('tenant')->dropIfExists('document_types');
    }
};
