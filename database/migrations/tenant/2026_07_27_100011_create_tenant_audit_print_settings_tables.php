<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'tenant';

    public function up(): void
    {
        // actor_user_id references brainventory_core.users.id — no cross-database FK; enforce in app layer.
        Schema::connection('tenant')->create('audit_events', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->string('auditable_type', 60);
            $table->unsignedBigInteger('auditable_id');
            $table->string('action', 40);
            $table->unsignedBigInteger('actor_user_id')->nullable();
            $table->json('changes')->nullable();
            $table->binary('ip', 16)->nullable();
            $table->timestamp('occurred_at')->useCurrent();

            $table->index(['auditable_type', 'auditable_id', 'occurred_at'], 'ix_ae_target');
            $table->index(['actor_user_id', 'occurred_at'], 'ix_ae_actor');
        });

        Schema::connection('tenant')->create('print_templates', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->unsignedSmallInteger('document_type_id')->nullable();
            $table->string('code', 80)->unique();
            $table->string('name', 120);
            $table->json('layout');
            $table->boolean('is_default')->default(false);

            $table->foreign('document_type_id', 'fk_pt_type')->references('id')->on('document_types');
        });

        // actor_user_id references brainventory_core.users.id — no cross-database FK; enforce in app layer.
        Schema::connection('tenant')->create('print_events', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->enum('kind', ['document', 'report']);
            $table->string('template_code', 80);
            $table->unsignedBigInteger('document_id')->nullable();
            $table->string('report_code', 40)->nullable();
            $table->json('parameters')->nullable();
            $table->unsignedBigInteger('actor_user_id')->nullable();
            $table->timestamp('occurred_at')->useCurrent();

            $table->index(['kind', 'template_code', 'occurred_at'], 'ix_pe_kind_time');
            $table->foreign('document_id', 'fk_pe_doc')->references('id')->on('documents');
        });

        Schema::connection('tenant')->create('announcements', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('title', 150);
            $table->text('body');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
        });

        Schema::connection('tenant')->create('settings', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->string('key', 80)->primary();
            $table->json('value');
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('settings');
        Schema::connection('tenant')->dropIfExists('announcements');
        Schema::connection('tenant')->dropIfExists('print_events');
        Schema::connection('tenant')->dropIfExists('print_templates');
        Schema::connection('tenant')->dropIfExists('audit_events');
    }
};
