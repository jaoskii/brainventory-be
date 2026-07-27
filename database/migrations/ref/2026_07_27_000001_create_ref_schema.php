<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'ref';

    public function up(): void
    {
        Schema::connection('ref')->create('countries', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedSmallInteger('id', true)->primary();
            $table->char('iso2', 2)->unique();
            $table->string('name', 80);
        });

        Schema::connection('ref')->create('provinces', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedSmallInteger('country_id');
            $table->string('name', 80);

            $table->index('country_id', 'ix_prov_country');
        });

        Schema::connection('ref')->create('cities', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedInteger('province_id');
            $table->string('name', 80);

            $table->index('province_id', 'ix_city_prov');
        });

        Schema::connection('ref')->create('currencies', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->char('code', 3)->primary();
            $table->string('name', 60);
            $table->unsignedTinyInteger('minor_unit')->default(2);
        });

        Schema::connection('ref')->create('uom_standards', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 15)->unique();
            $table->string('name', 60);
            $table->enum('dimension', ['count', 'mass', 'volume', 'length', 'area'])->default('count');
        });

        Schema::connection('ref')->create('coa_templates', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 40)->unique();
            $table->string('name', 120);
            $table->json('definition');
        });

        Schema::connection('ref')->create('tax_codes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 20)->unique();
            $table->string('name', 80);
            $table->enum('kind', ['vat', 'ewt', 'other']);
            $table->decimal('rate', 9, 6)->default(0);
            $table->boolean('is_withholding')->default(false);
        });

        Schema::connection('ref')->create('report_definitions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 40)->unique();
            $table->string('name', 150);
            $table->string('category', 60);
            $table->json('parameters');
            $table->string('query_key', 80);
            $table->json('output_formats');
            $table->unsignedInteger('legacy_prints')->default(0);
            $table->enum('status', ['planned', 'ported', 'dropped'])->default('planned');
        });
    }

    public function down(): void
    {
        Schema::connection('ref')->dropIfExists('report_definitions');
        Schema::connection('ref')->dropIfExists('tax_codes');
        Schema::connection('ref')->dropIfExists('coa_templates');
        Schema::connection('ref')->dropIfExists('uom_standards');
        Schema::connection('ref')->dropIfExists('currencies');
        Schema::connection('ref')->dropIfExists('cities');
        Schema::connection('ref')->dropIfExists('provinces');
        Schema::connection('ref')->dropIfExists('countries');
    }
};
