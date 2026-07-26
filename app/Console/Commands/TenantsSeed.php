<?php

namespace App\Console\Commands;

use App\Models\Core\Tenant;
use App\Tenancy\TenantContext;
use Illuminate\Console\Command;
use Throwable;

class TenantsSeed extends Command
{
    protected $signature = 'tenants:seed {--class=Database\\Seeders\\TenantDatabaseSeeder : Seeder class to run}';

    protected $description = 'Seed all active tenant databases';

    public function handle(): int
    {
        $tenants = Tenant::query()->where('status', 'active')->orderBy('slug')->get();

        if ($tenants->isEmpty()) {
            $this->warn('No active tenants found.');

            return self::SUCCESS;
        }

        $failed = 0;

        foreach ($tenants as $tenant) {
            $this->info("Seeding tenant: {$tenant->slug}");

            try {
                TenantContext::runAs($tenant, function () {
                    $this->call('db:seed', [
                        '--database' => 'tenant',
                        '--class' => $this->option('class'),
                        '--force' => true,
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
