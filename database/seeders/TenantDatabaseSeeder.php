<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Tenant-scoped seed entrypoint.
 * Called by: TenantProvision, tenants:seed (--class).
 */
class TenantDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DocumentTypesSeeder::class,
            PermissionsSeeder::class,
        ]);

        $standards = DB::connection('ref')->table('uom_standards')->orderBy('id')->get();

        foreach ($standards as $standard) {
            DB::connection('tenant')->table('uoms')->updateOrInsert(
                ['code' => $standard->code],
                ['name' => $standard->name]
            );
        }

        $taxonomies = [
            ['code' => 'classification', 'name' => 'Classification', 'applies_to' => 'item'],
            ['code' => 'division', 'name' => 'Division', 'applies_to' => 'item'],
            ['code' => 'category', 'name' => 'Category', 'applies_to' => 'item'],
            ['code' => 'brand', 'name' => 'Brand', 'applies_to' => 'item'],
            ['code' => 'principal', 'name' => 'Principal', 'applies_to' => 'item'],
            ['code' => 'model', 'name' => 'Model', 'applies_to' => 'item'],
            ['code' => 'party_category', 'name' => 'Party Category', 'applies_to' => 'party'],
        ];

        foreach ($taxonomies as $taxonomy) {
            DB::connection('tenant')->table('taxonomies')->updateOrInsert(
                ['code' => $taxonomy['code']],
                $taxonomy
            );
        }
    }
}
