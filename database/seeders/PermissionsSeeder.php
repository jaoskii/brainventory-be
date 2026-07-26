<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds permissions as module.action and grants all to the admin role.
 * Called by: TenantDatabaseSeeder.
 */
class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $actions = ['view', 'create', 'edit', 'delete', 'post', 'unpost', 'lock', 'unlock', 'print'];

        $moduleCodes = DB::connection('core')->table('modules')->orderBy('sort_order')->pluck('code');

        if ($moduleCodes->isEmpty()) {
            $moduleCodes = collect([
                'stockcard', 'customer', 'supplier', 'SJ', 'SO', 'CR', 'RR', 'CV', 'TS', 'AJ',
                'IS', 'AR', 'AP', 'GJ', 'reports', 'useraccess',
            ]);
        }

        foreach ($moduleCodes as $moduleCode) {
            foreach ($actions as $action) {
                $code = "{$moduleCode}.{$action}";
                DB::connection('tenant')->table('permissions')->updateOrInsert(
                    ['code' => $code],
                    [
                        'module_code' => $moduleCode,
                        'action' => $action,
                    ]
                );
            }
        }

        DB::connection('tenant')->table('roles')->updateOrInsert(
            ['code' => 'admin'],
            ['name' => 'Administrator', 'is_system' => 1]
        );

        $adminRoleId = DB::connection('tenant')->table('roles')->where('code', 'admin')->value('id');
        $permissionIds = DB::connection('tenant')->table('permissions')->pluck('id');

        foreach ($permissionIds as $permissionId) {
            DB::connection('tenant')->table('role_permissions')->updateOrInsert(
                ['role_id' => $adminRoleId, 'permission_id' => $permissionId],
                []
            );
        }
    }
}
