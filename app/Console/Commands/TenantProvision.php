<?php

namespace App\Console\Commands;

use App\Models\Core\Tenant;
use App\Tenancy\TenantContext;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Throwable;

class TenantProvision extends Command
{
    protected $signature = 'tenants:provision {slug : Tenant slug (database will be bv_{slug})} {--name= : Display name for the tenant}';

    protected $description = 'Create a tenant database, migrate, seed, and mark active';

    public function handle(): int
    {
        $slug = strtolower(trim((string) $this->argument('slug')));

        if (! preg_match('/^[a-z0-9](?:[a-z0-9_-]*[a-z0-9])?$/', $slug)) {
            throw new InvalidArgumentException('Invalid tenant slug.');
        }

        $dbName = "bv_{$slug}";
        $name = $this->option('name') ?: ucfirst(str_replace(['-', '_'], ' ', $slug));

        if (Tenant::query()->where('slug', $slug)->orWhere('db_name', $dbName)->exists()) {
            $this->error("Tenant already exists for slug [{$slug}] or database [{$dbName}].");

            return self::FAILURE;
        }

        $this->info("Creating database {$dbName}...");

        DB::connection('core')->statement(
            "CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );

        $tenant = Tenant::query()->create([
            'slug' => $slug,
            'name' => $name,
            'db_name' => $dbName,
            'status' => 'provisioning',
        ]);

        try {
            TenantContext::bind($tenant);

            $this->info('Running tenant migrations...');
            $this->call('migrate', [
                '--database' => 'tenant',
                '--path' => 'database/migrations/tenant',
                '--force' => true,
            ]);

            $this->info('Seeding tenant database...');
            $this->call('db:seed', [
                '--class' => 'Database\\Seeders\\TenantDatabaseSeeder',
                '--database' => 'tenant',
                '--force' => true,
            ]);

            $tenant->update(['status' => 'active']);

            $this->info("Tenant [{$slug}] provisioned successfully.");

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error("Provisioning failed for [{$slug}]: {$exception->getMessage()}");

            return self::FAILURE;
        } finally {
            TenantContext::clear();
        }
    }
}
