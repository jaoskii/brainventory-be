<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Core control-plane seed entrypoint.
 * Called by: DatabaseSeeder when --database=core.
 */
class CoreDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ModulesSeeder::class,
        ]);
    }
}
