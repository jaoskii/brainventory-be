<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Default seeder used by `db:seed`.
 * Routes to core/ref/tenant seeders based on --database.
 * Called by: artisan db:seed, TenantProvision (via --class override), TenantsSeed.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $connection = $this->command?->option('database')
            ?? config('database.default');

        match ($connection) {
            'core' => $this->call(CoreDatabaseSeeder::class),
            'ref' => $this->call(RefDataSeeder::class),
            'tenant' => $this->call(TenantDatabaseSeeder::class),
            default => $this->call([
                CoreDatabaseSeeder::class,
                RefDataSeeder::class,
            ]),
        };
    }
}
