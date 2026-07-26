<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'core';

    public function up(): void
    {
        Schema::connection('core')->create('tenants', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('name', 150);
            $table->string('db_name', 64)->unique();
            $table->enum('status', ['provisioning', 'active', 'suspended', 'archived'])->default('provisioning');
            $table->string('timezone', 64)->default('Asia/Manila');
            $table->char('base_currency', 3)->default('PHP');
            $table->unsignedTinyInteger('fiscal_year_start_month')->default(1);
            $table->json('settings')->nullable();
            $table->timestamps();
        });

        Schema::connection('core')->create('users', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->string('email', 190)->unique();
            $table->string('name', 150);
            $table->string('password');
            $table->boolean('is_superadmin')->default(false);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::connection('core')->create('password_reset_tokens', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::connection('core')->create('sessions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::connection('core')->create('tenant_users', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants');
            $table->foreignId('user_id')->constrained('users');
            $table->enum('status', ['active', 'disabled'])->default('active');
            $table->timestamps();

            $table->unique(['tenant_id', 'user_id'], 'uq_tenant_user');
        });

        Schema::connection('core')->create('modules', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 100);
            $table->string('module_group', 40);
            $table->string('route', 120);
            $table->string('icon', 60)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_vertical')->default(false);
        });

        Schema::connection('core')->create('tenant_modules', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->foreignId('tenant_id')->constrained('tenants');
            $table->foreignId('module_id')->constrained('modules');
            $table->boolean('enabled')->default(true);
            $table->json('config')->nullable();

            $table->primary(['tenant_id', 'module_id']);
        });

        Schema::connection('core')->create('admin_audit_events', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->unsignedBigInteger('actor_user_id')->nullable();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->string('action', 80);
            $table->json('payload')->nullable();
            $table->binary('ip', 16)->nullable();
            $table->timestamp('occurred_at')->useCurrent();

            $table->index(['tenant_id', 'occurred_at'], 'ix_aae_tenant_time');
        });

        Schema::connection('core')->create('login_attempts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->string('email', 190);
            $table->string('tenant_slug', 50)->nullable();
            $table->boolean('succeeded');
            $table->binary('ip', 16)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('occurred_at')->useCurrent();

            $table->index(['email', 'occurred_at'], 'ix_la_email_time');
        });

        Schema::connection('core')->create('cache', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration')->index();
        });

        Schema::connection('core')->create('cache_locks', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration')->index();
        });

        Schema::connection('core')->create('jobs', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedSmallInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::connection('core')->create('job_batches', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::connection('core')->create('failed_jobs', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->string('uuid')->unique();
            $table->string('connection');
            $table->string('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();

            $table->index(['connection', 'queue', 'failed_at']);
        });

        Schema::connection('core')->create('personal_access_tokens', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->id();
            $table->morphs('tokenable');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('core')->dropIfExists('personal_access_tokens');
        Schema::connection('core')->dropIfExists('failed_jobs');
        Schema::connection('core')->dropIfExists('job_batches');
        Schema::connection('core')->dropIfExists('jobs');
        Schema::connection('core')->dropIfExists('cache_locks');
        Schema::connection('core')->dropIfExists('cache');
        Schema::connection('core')->dropIfExists('login_attempts');
        Schema::connection('core')->dropIfExists('admin_audit_events');
        Schema::connection('core')->dropIfExists('tenant_modules');
        Schema::connection('core')->dropIfExists('modules');
        Schema::connection('core')->dropIfExists('tenant_users');
        Schema::connection('core')->dropIfExists('sessions');
        Schema::connection('core')->dropIfExists('password_reset_tokens');
        Schema::connection('core')->dropIfExists('users');
        Schema::connection('core')->dropIfExists('tenants');
    }
};
