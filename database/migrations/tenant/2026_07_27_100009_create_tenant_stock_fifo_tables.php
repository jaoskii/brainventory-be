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
        Schema::connection('tenant')->create('stock_moves', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('document_line_id');
            $table->unsignedInteger('item_id');
            $table->unsignedInteger('warehouse_id');
            $table->unsignedInteger('location_id')->nullable();
            $table->decimal('qty_in', 19, 10)->default(0);
            $table->decimal('qty_out', 19, 10)->default(0);
            $table->decimal('unit_cost', 19, 6)->default(0);
            $table->decimal('total_cost', 19, 6)->default(0);
            $table->date('expiry_date')->nullable();
            $table->dateTime('occurred_at');

            $table->index(['item_id', 'warehouse_id', 'occurred_at'], 'ix_sm_item_wh_time');
            $table->index('document_id', 'ix_sm_doc');
            $table->foreign('document_id', 'fk_sm_doc')->references('id')->on('documents');
            $table->foreign('document_line_id', 'fk_sm_line')->references('id')->on('document_lines')->cascadeOnDelete();
            $table->foreign('item_id', 'fk_sm_item')->references('id')->on('items');
            $table->foreign('warehouse_id', 'fk_sm_wh')->references('id')->on('warehouses');
        });

        DB::connection('tenant')->statement(
            'ALTER TABLE stock_moves ADD CONSTRAINT chk_sm_dir CHECK (qty_in = 0 OR qty_out = 0)'
        );

        // location_id, expiry_date, serial_no, uom_id are pull-filter attributes on inbound layers,
        // not a batch-tracking system.
        Schema::connection('tenant')->create('cost_layers', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('stock_move_id')->unique();
            $table->unsignedInteger('item_id');
            $table->unsignedInteger('warehouse_id');
            $table->unsignedInteger('location_id')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('serial_no', 60)->nullable();
            $table->unsignedInteger('uom_id')->nullable();
            $table->decimal('qty_original', 19, 10);
            $table->decimal('qty_remaining', 19, 10);
            $table->decimal('unit_cost', 19, 6);
            $table->dateTime('acquired_at');

            $table->index(['item_id', 'warehouse_id', 'acquired_at', 'id'], 'ix_cl_fifo');
            $table->index(['item_id', 'warehouse_id', 'location_id', 'expiry_date'], 'ix_cl_filter');
            $table->foreign('stock_move_id', 'fk_cl_move')->references('id')->on('stock_moves')->cascadeOnDelete();
            $table->foreign('location_id', 'fk_cl_loc')->references('id')->on('warehouse_locations');
        });

        DB::connection('tenant')->statement(
            'ALTER TABLE cost_layers ADD CONSTRAINT chk_cl_rem CHECK (qty_remaining >= 0 AND qty_remaining <= qty_original)'
        );

        Schema::connection('tenant')->create('cost_consumptions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('stock_move_id');
            $table->unsignedBigInteger('cost_layer_id');
            $table->decimal('qty', 19, 10);
            $table->decimal('unit_cost', 19, 6);
            $table->decimal('total_cost', 19, 6);

            $table->index('stock_move_id', 'ix_cc_move');
            $table->index('cost_layer_id', 'ix_cc_layer');
            $table->foreign('stock_move_id', 'fk_cc_move')->references('id')->on('stock_moves')->cascadeOnDelete();
            $table->foreign('cost_layer_id', 'fk_cc_layer')->references('id')->on('cost_layers');
        });

        Schema::connection('tenant')->create('stock_balances', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('item_id');
            $table->unsignedInteger('warehouse_id');
            $table->decimal('qty_on_hand', 19, 10)->default(0);
            $table->decimal('total_value', 19, 6)->default(0);
            $table->timestamp('updated_at')->nullable();

            $table->primary(['item_id', 'warehouse_id']);
            $table->foreign('item_id', 'fk_sb_item')->references('id')->on('items')->cascadeOnDelete();
            $table->foreign('warehouse_id', 'fk_sb_wh')->references('id')->on('warehouses');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('stock_balances');
        Schema::connection('tenant')->dropIfExists('cost_consumptions');
        Schema::connection('tenant')->dropIfExists('cost_layers');
        Schema::connection('tenant')->dropIfExists('stock_moves');
    }
};
