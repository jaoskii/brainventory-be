<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('roles', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 40)->unique();
            $table->string('name', 80);
            $table->boolean('is_system')->default(false);
        });

        Schema::connection('tenant')->create('permissions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('id', true)->primary();
            $table->string('code', 80)->unique();
            $table->string('module_code', 40);
            $table->string('action', 40);

            $table->index('module_code', 'ix_perm_module');
        });

        Schema::connection('tenant')->create('role_permissions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedInteger('role_id');
            $table->unsignedInteger('permission_id');

            $table->primary(['role_id', 'permission_id']);
            $table->foreign('role_id', 'fk_rp_role')->references('id')->on('roles')->cascadeOnDelete();
            $table->foreign('permission_id', 'fk_rp_perm')->references('id')->on('permissions')->cascadeOnDelete();
        });

        // user_id references brainventory_core.users.id — no cross-database FK; enforce in app layer.
        Schema::connection('tenant')->create('user_roles', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('role_id');

            $table->primary(['user_id', 'role_id']);
            $table->foreign('role_id', 'fk_ur_role')->references('id')->on('roles')->cascadeOnDelete();
        });

        // user_id references brainventory_core.users.id — no cross-database FK; enforce in app layer.
        Schema::connection('tenant')->create('user_branch_access', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_0900_ai_ci';

            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('branch_id');

            $table->primary(['user_id', 'branch_id']);
            $table->foreign('branch_id', 'fk_uba_branch')->references('id')->on('branches')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('user_branch_access');
        Schema::connection('tenant')->dropIfExists('user_roles');
        Schema::connection('tenant')->dropIfExists('role_permissions');
        Schema::connection('tenant')->dropIfExists('permissions');
        Schema::connection('tenant')->dropIfExists('roles');
    }
};
