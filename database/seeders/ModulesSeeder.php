<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Active legacy left_menu modules minus PR (dropped). Sourced from PARITY-LEDGER.md.
 * Called by: CoreDatabaseSeeder.
 */
class ModulesSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            ['code' => 'stockcard', 'name' => 'Stockcard', 'module_group' => 'masterfile', 'route' => '/stockcard', 'sort_order' => 10],
            ['code' => 'customer', 'name' => 'Customer', 'module_group' => 'masterfile', 'route' => '/customer', 'sort_order' => 20],
            ['code' => 'supplier', 'name' => 'Supplier', 'module_group' => 'masterfile', 'route' => '/supplier', 'sort_order' => 30],
            ['code' => 'agent', 'name' => 'Agent', 'module_group' => 'masterfile', 'route' => '/agent', 'sort_order' => 40],
            ['code' => 'coa', 'name' => 'Chart of Accounts', 'module_group' => 'masterfile', 'route' => '/coa', 'sort_order' => 50],
            ['code' => 'warehouse', 'name' => 'Warehouse', 'module_group' => 'masterfile', 'route' => '/warehouse', 'sort_order' => 60],
            ['code' => 'categories', 'name' => 'Cust/Supp Categories', 'module_group' => 'masterfile', 'route' => '/categories', 'sort_order' => 70],
            ['code' => 'taxmenu', 'name' => 'Tax Menu', 'module_group' => 'masterfile', 'route' => '/taxmenu', 'sort_order' => 80],
            ['code' => 'taxonomy', 'name' => 'Taxonomy', 'module_group' => 'masterfile', 'route' => '/taxonomy', 'sort_order' => 90],
            ['code' => 'RR', 'name' => 'Receiving Report', 'module_group' => 'purchases', 'route' => '/rr', 'sort_order' => 100],
            ['code' => 'DM', 'name' => 'Purchase Return', 'module_group' => 'purchases', 'route' => '/dm', 'sort_order' => 110],
            ['code' => 'SP', 'name' => 'Supplier Price Change', 'module_group' => 'purchases', 'route' => '/sp', 'sort_order' => 120],
            ['code' => 'PO', 'name' => 'Purchase Order', 'module_group' => 'purchases', 'route' => '/po', 'sort_order' => 130],
            ['code' => 'SJ', 'name' => 'Sales Journal', 'module_group' => 'sales', 'route' => '/sj', 'sort_order' => 200],
            ['code' => 'SO', 'name' => 'Sales Order', 'module_group' => 'sales', 'route' => '/so', 'sort_order' => 210],
            ['code' => 'CM', 'name' => 'Sales Return', 'module_group' => 'sales', 'route' => '/cm', 'sort_order' => 220],
            ['code' => 'MI', 'name' => 'Material Issuance', 'module_group' => 'sales', 'route' => '/mi', 'sort_order' => 230],
            ['code' => 'TS', 'name' => 'Stock Transfer', 'module_group' => 'inventory', 'route' => '/ts', 'sort_order' => 300],
            ['code' => 'AJ', 'name' => 'Inventory Adjustment', 'module_group' => 'inventory', 'route' => '/aj', 'sort_order' => 310],
            ['code' => 'IS', 'name' => 'Inventory Setup', 'module_group' => 'inventory', 'route' => '/is', 'sort_order' => 320],
            ['code' => 'TR', 'name' => 'Stock Transfer Request', 'module_group' => 'inventory', 'route' => '/tr', 'sort_order' => 330],
            ['code' => 'PC', 'name' => 'Physical Count', 'module_group' => 'inventory', 'route' => '/pc', 'sort_order' => 340],
            ['code' => 'CV', 'name' => 'Cash/Check Voucher', 'module_group' => 'payables', 'route' => '/cv', 'sort_order' => 400],
            ['code' => 'AP', 'name' => 'AP Setup', 'module_group' => 'payables', 'route' => '/ap', 'sort_order' => 410],
            ['code' => 'PV', 'name' => 'AP Voucher', 'module_group' => 'payables', 'route' => '/pv', 'sort_order' => 420],
            ['code' => 'TW', 'name' => 'Tax Withheld', 'module_group' => 'payables', 'route' => '/tw', 'sort_order' => 430],
            ['code' => 'CR', 'name' => 'Received Payment', 'module_group' => 'receivables', 'route' => '/cr', 'sort_order' => 500],
            ['code' => 'AR', 'name' => 'AR Setup', 'module_group' => 'receivables', 'route' => '/ar', 'sort_order' => 510],
            ['code' => 'KR', 'name' => 'Counter Receipt', 'module_group' => 'receivables', 'route' => '/kr', 'sort_order' => 520],
            ['code' => 'GJ', 'name' => 'General Journal', 'module_group' => 'accounting', 'route' => '/gj', 'sort_order' => 600],
            ['code' => 'DS', 'name' => 'Deposit Slip', 'module_group' => 'accounting', 'route' => '/ds', 'sort_order' => 610],
            ['code' => 'bankrecon', 'name' => 'Bank Reconciliation', 'module_group' => 'accounting', 'route' => '/bankrecon', 'sort_order' => 620],
            ['code' => 'terms', 'name' => 'Manage Terms', 'module_group' => 'utility', 'route' => '/terms', 'sort_order' => 700],
            ['code' => 'docprefix', 'name' => 'Manage Prefixes', 'module_group' => 'utility', 'route' => '/docprefix', 'sort_order' => 710],
            ['code' => 'notification', 'name' => 'Unposted Transactions', 'module_group' => 'utility', 'route' => '/notification', 'sort_order' => 720],
            ['code' => 'audittrail', 'name' => 'Audit Trail', 'module_group' => 'utility', 'route' => '/audittrail', 'sort_order' => 730],
            ['code' => 'changeitem', 'name' => 'Change Item', 'module_group' => 'utility', 'route' => '/changeitem', 'sort_order' => 740],
            ['code' => 'ewtsetup', 'name' => 'EWT Setup', 'module_group' => 'utility', 'route' => '/ewtsetup', 'sort_order' => 750],
            ['code' => 'productinquiry', 'name' => 'Product Inquiry', 'module_group' => 'utility', 'route' => '/productinquiry', 'sort_order' => 760],
            ['code' => 'transupdate', 'name' => 'Transaction Updater', 'module_group' => 'utility', 'route' => '/transupdate', 'sort_order' => 770],
            ['code' => 'useraccess', 'name' => 'Manage User Access', 'module_group' => 'admin', 'route' => '/useraccess', 'sort_order' => 800],
            ['code' => 'branchaccess', 'name' => 'Branch Access', 'module_group' => 'admin', 'route' => '/branchaccess', 'sort_order' => 810],
            ['code' => 'logtracer', 'name' => 'Print Log Tracer', 'module_group' => 'admin', 'route' => '/logtracer', 'sort_order' => 820],
            ['code' => 'themer', 'name' => 'Theme Customizer', 'module_group' => 'admin', 'route' => '/themer', 'sort_order' => 830],
            ['code' => 'syslock', 'name' => 'System Lockdate', 'module_group' => 'admin', 'route' => '/syslock', 'sort_order' => 840],
            ['code' => 'systemanon', 'name' => 'System Announcements', 'module_group' => 'admin', 'route' => '/systemanon', 'sort_order' => 850],
            ['code' => 'reports', 'name' => 'Reports', 'module_group' => 'accounting', 'route' => '/reports', 'sort_order' => 900],
        ];

        foreach ($modules as $module) {
            DB::connection('core')->table('modules')->updateOrInsert(
                ['code' => $module['code']],
                array_merge($module, [
                    'icon' => null,
                    'is_vertical' => 0,
                ])
            );
        }
    }
}
