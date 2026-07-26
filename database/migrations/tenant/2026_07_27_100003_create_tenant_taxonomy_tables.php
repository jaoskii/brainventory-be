<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('taxonomies', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 40)->unique();
            $table->string('name', 80);
            $table->enum('applies_to', ['item', 'party', 'both'])->default('item');
        });

        Schema::connection('tenant')->create('taxonomy_terms', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedInteger('taxonomy_id');
            $table->unsignedInteger('parent_id')->nullable();
            $table->string('code', 40);
            $table->string('name', 120);
            $table->boolean('is_active')->default(true);

            $table->unique(['taxonomy_id', 'code'], 'uq_tt');
            $table->foreign('taxonomy_id', 'fk_tt_tax')->references('id')->on('taxonomies');
            $table->foreign('parent_id', 'fk_tt_parent')->references('id')->on('taxonomy_terms');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('taxonomy_terms');
        Schema::connection('tenant')->dropIfExists('taxonomies');
    }
};
