<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('terms', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 30)->unique();
            $table->string('name', 80);
            $table->smallInteger('days')->default(0);
            $table->boolean('is_cod')->default(false);
        });

        Schema::connection('tenant')->create('price_groups', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 30)->unique();
            $table->string('name', 80);
        });

        Schema::connection('tenant')->create('parties', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->string('legal_name', 150)->nullable();
            $table->string('tax_id', 40)->nullable();
            $table->unsignedInteger('default_terms_id')->nullable();
            $table->unsignedInteger('price_group_id')->nullable();
            $table->unsignedInteger('agent_id')->nullable();
            $table->string('vat_type', 20)->nullable();
            $table->decimal('credit_limit', 19, 6)->default(0);
            $table->boolean('is_active')->default(true);
            $table->json('custom')->nullable();
            $table->timestamps();

            $table->index('name', 'ix_party_name');
            $table->foreign('agent_id', 'fk_party_agent')->references('id')->on('parties');
            $table->foreign('default_terms_id', 'fk_party_terms')->references('id')->on('terms');
            $table->foreign('price_group_id', 'fk_party_pg')->references('id')->on('price_groups');
        });

        Schema::connection('tenant')->create('party_roles', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('party_id');
            $table->enum('role', ['customer', 'supplier', 'agent', 'employee']);

            $table->primary(['party_id', 'role']);
            $table->foreign('party_id', 'fk_pr_party')->references('id')->on('parties')->cascadeOnDelete();
        });

        Schema::connection('tenant')->create('party_addresses', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedInteger('party_id');
            $table->enum('kind', ['billing', 'shipping', 'other'])->default('billing');
            $table->string('line1', 190)->nullable();
            $table->string('line2', 190)->nullable();
            // city_id references brainventory_ref.cities — no cross-database FK; enforce in app layer.
            $table->unsignedInteger('city_id')->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->boolean('is_default')->default(false);

            $table->foreign('party_id', 'fk_pa_party')->references('id')->on('parties')->cascadeOnDelete();
        });

        Schema::connection('tenant')->create('party_contacts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedInteger('party_id');
            $table->string('name', 120)->nullable();
            $table->string('position', 80)->nullable();
            $table->string('email', 190)->nullable();
            $table->string('phone', 60)->nullable();
            $table->string('mobile', 60)->nullable();
            $table->boolean('is_primary')->default(false);

            $table->foreign('party_id', 'fk_pc_party')->references('id')->on('parties')->cascadeOnDelete();
        });

        Schema::connection('tenant')->create('party_taxonomy_terms', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('party_id');
            $table->unsignedInteger('term_id');

            $table->primary(['party_id', 'term_id']);
            $table->foreign('party_id', 'fk_ptt_party')->references('id')->on('parties')->cascadeOnDelete();
            $table->foreign('term_id', 'fk_ptt_term')->references('id')->on('taxonomy_terms');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('party_taxonomy_terms');
        Schema::connection('tenant')->dropIfExists('party_contacts');
        Schema::connection('tenant')->dropIfExists('party_addresses');
        Schema::connection('tenant')->dropIfExists('party_roles');
        Schema::connection('tenant')->dropIfExists('parties');
        Schema::connection('tenant')->dropIfExists('price_groups');
        Schema::connection('tenant')->dropIfExists('terms');
    }
};
