<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('uoms', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 15)->unique();
            $table->string('name', 60);
        });

        Schema::connection('tenant')->create('items', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('barcode', 60)->unique();
            $table->string('code', 60)->nullable();
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->unsignedInteger('base_uom_id');
            $table->enum('item_type', ['stock', 'non_stock', 'service', 'set'])->default('stock');
            $table->enum('costing_method', ['fifo', 'average'])->default('fifo');
            $table->string('vat_type', 20)->nullable();
            $table->boolean('is_serialized')->default(false);
            $table->boolean('has_expiry')->default(false);
            $table->boolean('is_active')->default(true);
            $table->json('custom')->nullable();
            $table->timestamps();

            $table->index('name', 'ix_item_name');
            $table->foreign('base_uom_id', 'fk_item_uom')->references('id')->on('uoms');
        });

        Schema::connection('tenant')->create('item_uoms', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedInteger('item_id');
            $table->unsignedInteger('uom_id');
            $table->decimal('factor', 19, 10)->default(1);
            $table->string('barcode', 60)->nullable();
            $table->boolean('is_base')->default(false);
            $table->boolean('is_purchase_default')->default(false);
            $table->boolean('is_sales_default')->default(false);

            $table->unique(['item_id', 'uom_id'], 'uq_iu');
            $table->foreign('item_id', 'fk_iu_item')->references('id')->on('items')->cascadeOnDelete();
            $table->foreign('uom_id', 'fk_iu_uom')->references('id')->on('uoms');
        });

        Schema::connection('tenant')->create('item_prices', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedInteger('item_id');
            $table->unsignedInteger('price_group_id')->nullable();
            $table->unsignedInteger('uom_id');
            $table->decimal('price', 19, 6)->default(0);
            $table->date('effective_from')->default('1900-01-01');

            $table->index(['item_id', 'price_group_id', 'uom_id', 'effective_from'], 'ix_ip_lookup');
            $table->foreign('item_id', 'fk_ip_item')->references('id')->on('items')->cascadeOnDelete();
            $table->foreign('price_group_id', 'fk_ip_pg')->references('id')->on('price_groups');
        });

        Schema::connection('tenant')->create('item_taxonomy_terms', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('item_id');
            $table->unsignedInteger('term_id');

            $table->primary(['item_id', 'term_id']);
            $table->foreign('item_id', 'fk_itt_item')->references('id')->on('items')->cascadeOnDelete();
            $table->foreign('term_id', 'fk_itt_term')->references('id')->on('taxonomy_terms');
        });

        Schema::connection('tenant')->create('item_warehouse_config', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('item_id');
            $table->unsignedInteger('warehouse_id');
            $table->decimal('min_qty', 19, 10)->default(0);
            $table->decimal('max_qty', 19, 10)->default(0);
            $table->unsignedInteger('default_location_id')->nullable();

            $table->primary(['item_id', 'warehouse_id']);
            $table->foreign('item_id', 'fk_iwc_item')->references('id')->on('items')->cascadeOnDelete();
            $table->foreign('warehouse_id', 'fk_iwc_wh')->references('id')->on('warehouses');
        });

        Schema::connection('tenant')->create('item_components', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('parent_item_id');
            $table->unsignedInteger('child_item_id');
            $table->decimal('qty', 19, 10)->default(1);
            $table->unsignedInteger('uom_id');

            $table->primary(['parent_item_id', 'child_item_id']);
            $table->foreign('parent_item_id', 'fk_ic_parent')->references('id')->on('items')->cascadeOnDelete();
            $table->foreign('child_item_id', 'fk_ic_child')->references('id')->on('items');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('item_components');
        Schema::connection('tenant')->dropIfExists('item_warehouse_config');
        Schema::connection('tenant')->dropIfExists('item_taxonomy_terms');
        Schema::connection('tenant')->dropIfExists('item_prices');
        Schema::connection('tenant')->dropIfExists('item_uoms');
        Schema::connection('tenant')->dropIfExists('items');
        Schema::connection('tenant')->dropIfExists('uoms');
    }
};
