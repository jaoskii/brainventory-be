<?php

namespace App\Console\Commands;

use App\Models\Core\Tenant;
use App\Tenancy\TenantContext;
use Illuminate\Console\Command;
use Throwable;

class TenantsRollback extends Command
{
    protected $signature = 'tenants:rollback {--step=1 : Number of migration batches to rollback}';

    protected $description = 'Rollback tenant migrations for all active tenants';

    public function handle(): int
    {
        $tenants = Tenant::query()->where('status', 'active')->orderBy('slug')->get();

        if ($tenants->isEmpty()) {
            $this->warn('No active tenants found.');

            return self::SUCCESS;
        }

        $failed = 0;

        foreach ($tenants as $tenant) {
            $this->info("Rolling back tenant: {$tenant->slug}");

            try {
                TenantContext::runAs($tenant, function () {
                    $this->call('migrate:rollback', [
                        '--database' => 'tenant',
                        '--path' => 'database/migrations/tenant',
                        '--force' => true,
                        '--step' => (int) $this->option('step'),
                    ]);
                });
            } catch (Throwable $exception) {
                $failed++;
                $this->error("Failed for {$tenant->slug}: {$exception->getMessage()}");
            }
        }

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
