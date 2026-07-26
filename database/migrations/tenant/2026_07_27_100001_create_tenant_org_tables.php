<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('branches', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 20)->unique();
            $table->string('name', 120);
            $table->string('address', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::connection('tenant')->create('warehouses', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedInteger('branch_id')->nullable();
            $table->string('code', 20)->unique();
            $table->string('name', 120);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('branch_id', 'fk_wh_branch')->references('id')->on('branches');
        });

        Schema::connection('tenant')->create('warehouse_locations', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedInteger('warehouse_id');
            $table->string('code', 40);
            $table->string('name', 120)->nullable();

            $table->unique(['warehouse_id', 'code'], 'uq_wl');
            $table->foreign('warehouse_id', 'fk_wl_wh')->references('id')->on('warehouses');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('warehouse_locations');
        Schema::connection('tenant')->dropIfExists('warehouses');
        Schema::connection('tenant')->dropIfExists('branches');
    }
};
