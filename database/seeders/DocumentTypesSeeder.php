<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Document type registry. Flags follow MIGRATION-PLAN §3.
 * Called by: TenantDatabaseSeeder.
 * SO is has_gl_lines=0, stock_direction=none (legacy transnum family).
 */
class DocumentTypesSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['code' => 'SJ', 'name' => 'Sales Journal', 'module_group' => 'sales', 'has_stock_lines' => 1, 'has_gl_lines' => 1, 'stock_direction' => 'out', 'party_role' => 'customer', 'is_opening_balance' => 0],
            ['code' => 'SO', 'name' => 'Sales Order', 'module_group' => 'sales', 'has_stock_lines' => 1, 'has_gl_lines' => 0, 'stock_direction' => 'none', 'party_role' => 'customer', 'is_opening_balance' => 0],
            ['code' => 'CR', 'name' => 'Received Payment', 'module_group' => 'receivables', 'has_stock_lines' => 0, 'has_gl_lines' => 1, 'stock_direction' => 'none', 'party_role' => 'customer', 'is_opening_balance' => 0],
            ['code' => 'RR', 'name' => 'Receiving Report', 'module_group' => 'purchases', 'has_stock_lines' => 1, 'has_gl_lines' => 1, 'stock_direction' => 'in', 'party_role' => 'supplier', 'is_opening_balance' => 0],
            ['code' => 'CV', 'name' => 'Cash/Check Voucher', 'module_group' => 'payables', 'has_stock_lines' => 0, 'has_gl_lines' => 1, 'stock_direction' => 'none', 'party_role' => 'supplier', 'is_opening_balance' => 0],
            ['code' => 'TS', 'name' => 'Stock Transfer', 'module_group' => 'inventory', 'has_stock_lines' => 1, 'has_gl_lines' => 1, 'stock_direction' => 'transfer', 'party_role' => 'none', 'is_opening_balance' => 0],
            ['code' => 'AJ', 'name' => 'Inventory Adjustment', 'module_group' => 'inventory', 'has_stock_lines' => 1, 'has_gl_lines' => 1, 'stock_direction' => 'in', 'party_role' => 'none', 'is_opening_balance' => 0],
            ['code' => 'IS', 'name' => 'Inventory Setup', 'module_group' => 'inventory', 'has_stock_lines' => 1, 'has_gl_lines' => 1, 'stock_direction' => 'in', 'party_role' => 'none', 'is_opening_balance' => 1],
            ['code' => 'AR', 'name' => 'AR Setup', 'module_group' => 'receivables', 'has_stock_lines' => 0, 'has_gl_lines' => 1, 'stock_direction' => 'none', 'party_role' => 'customer', 'is_opening_balance' => 1],
            ['code' => 'AP', 'name' => 'AP Setup', 'module_group' => 'payables', 'has_stock_lines' => 0, 'has_gl_lines' => 1, 'stock_direction' => 'none', 'party_role' => 'supplier', 'is_opening_balance' => 1],
            ['code' => 'GJ', 'name' => 'General Journal', 'module_group' => 'accounting', 'has_stock_lines' => 0, 'has_gl_lines' => 1, 'stock_direction' => 'none', 'party_role' => 'none', 'is_opening_balance' => 0],
            ['code' => 'CM', 'name' => 'Sales Return', 'module_group' => 'sales', 'has_stock_lines' => 1, 'has_gl_lines' => 1, 'stock_direction' => 'in', 'party_role' => 'customer', 'is_opening_balance' => 0],
            ['code' => 'DM', 'name' => 'Purchase Return', 'module_group' => 'purchases', 'has_stock_lines' => 1, 'has_gl_lines' => 1, 'stock_direction' => 'out', 'party_role' => 'supplier', 'is_opening_balance' => 0],
            ['code' => 'MI', 'name' => 'Material Issuance', 'module_group' => 'sales', 'has_stock_lines' => 1, 'has_gl_lines' => 1, 'stock_direction' => 'out', 'party_role' => 'none', 'is_opening_balance' => 0],
            ['code' => 'PV', 'name' => 'AP Voucher', 'module_group' => 'payables', 'has_stock_lines' => 0, 'has_gl_lines' => 1, 'stock_direction' => 'none', 'party_role' => 'supplier', 'is_opening_balance' => 0],
            ['code' => 'PC', 'name' => 'Physical Count', 'module_group' => 'inventory', 'has_stock_lines' => 1, 'has_gl_lines' => 0, 'stock_direction' => 'none', 'party_role' => 'none', 'is_opening_balance' => 0],
            ['code' => 'TR', 'name' => 'Stock Transfer Request', 'module_group' => 'inventory', 'has_stock_lines' => 1, 'has_gl_lines' => 0, 'stock_direction' => 'none', 'party_role' => 'none', 'is_opening_balance' => 0],
            ['code' => 'TW', 'name' => 'Tax Withheld', 'module_group' => 'payables', 'has_stock_lines' => 0, 'has_gl_lines' => 1, 'stock_direction' => 'none', 'party_role' => 'supplier', 'is_opening_balance' => 0],
            ['code' => 'SP', 'name' => 'Supplier Price Change', 'module_group' => 'purchases', 'has_stock_lines' => 1, 'has_gl_lines' => 0, 'stock_direction' => 'none', 'party_role' => 'supplier', 'is_opening_balance' => 0],
            ['code' => 'KR', 'name' => 'Counter Receipt', 'module_group' => 'receivables', 'has_stock_lines' => 0, 'has_gl_lines' => 0, 'stock_direction' => 'none', 'party_role' => 'customer', 'is_opening_balance' => 0],
            ['code' => 'DS', 'name' => 'Deposit Slip', 'module_group' => 'accounting', 'has_stock_lines' => 0, 'has_gl_lines' => 1, 'stock_direction' => 'none', 'party_role' => 'none', 'is_opening_balance' => 0],
            ['code' => 'PO', 'name' => 'Purchase Order', 'module_group' => 'purchases', 'has_stock_lines' => 1, 'has_gl_lines' => 0, 'stock_direction' => 'none', 'party_role' => 'supplier', 'is_opening_balance' => 0],
        ];

        foreach ($types as $type) {
            DB::connection('tenant')->table('document_types')->updateOrInsert(
                ['code' => $type['code']],
                array_merge($type, [
                    'posting_profile' => null,
                    'config' => null,
                ])
            );
        }
    }
}
