<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Shared reference data for brainventory_ref.
 * Called by: DatabaseSeeder when --database=ref.
 */
class RefDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::connection('ref')->table('currencies')->updateOrInsert(
            ['code' => 'PHP'],
            ['name' => 'Philippine Peso', 'minor_unit' => 2]
        );
        DB::connection('ref')->table('currencies')->updateOrInsert(
            ['code' => 'USD'],
            ['name' => 'US Dollar', 'minor_unit' => 2]
        );

        DB::connection('ref')->table('countries')->updateOrInsert(
            ['iso2' => 'PH'],
            ['name' => 'Philippines']
        );

        $uoms = [
            ['code' => 'PCS', 'name' => 'Piece', 'dimension' => 'count'],
            ['code' => 'BOX', 'name' => 'Box', 'dimension' => 'count'],
            ['code' => 'CS', 'name' => 'Case', 'dimension' => 'count'],
            ['code' => 'KG', 'name' => 'Kilogram', 'dimension' => 'mass'],
            ['code' => 'G', 'name' => 'Gram', 'dimension' => 'mass'],
            ['code' => 'L', 'name' => 'Liter', 'dimension' => 'volume'],
            ['code' => 'ML', 'name' => 'Milliliter', 'dimension' => 'volume'],
            ['code' => 'M', 'name' => 'Meter', 'dimension' => 'length'],
            ['code' => 'CM', 'name' => 'Centimeter', 'dimension' => 'length'],
        ];

        foreach ($uoms as $uom) {
            DB::connection('ref')->table('uom_standards')->updateOrInsert(
                ['code' => $uom['code']],
                $uom
            );
        }

        $taxCodes = [
            ['code' => 'VAT', 'name' => 'VAT 12%', 'kind' => 'vat', 'rate' => 0.12, 'is_withholding' => 0],
            ['code' => 'ZERO', 'name' => 'Zero-Rated', 'kind' => 'vat', 'rate' => 0, 'is_withholding' => 0],
            ['code' => 'EXEMPT', 'name' => 'VAT Exempt', 'kind' => 'vat', 'rate' => 0, 'is_withholding' => 0],
            ['code' => 'EWT-1', 'name' => 'EWT 1%', 'kind' => 'ewt', 'rate' => 0.01, 'is_withholding' => 1],
            ['code' => 'EWT-2', 'name' => 'EWT 2%', 'kind' => 'ewt', 'rate' => 0.02, 'is_withholding' => 1],
            ['code' => 'EWT-5', 'name' => 'EWT 5%', 'kind' => 'ewt', 'rate' => 0.05, 'is_withholding' => 1],
            ['code' => 'EWT-10', 'name' => 'EWT 10%', 'kind' => 'ewt', 'rate' => 0.10, 'is_withholding' => 1],
        ];

        foreach ($taxCodes as $tax) {
            DB::connection('ref')->table('tax_codes')->updateOrInsert(
                ['code' => $tax['code']],
                $tax
            );
        }

        DB::connection('ref')->table('coa_templates')->updateOrInsert(
            ['code' => 'ph-basic'],
            [
                'name' => 'Philippines Basic COA',
                'definition' => json_encode([
                    ['code' => '1000', 'name' => 'Assets', 'type' => 'asset', 'normal_side' => 'debit', 'is_postable' => false],
                    ['code' => '1100', 'name' => 'Cash on Hand', 'type' => 'asset', 'normal_side' => 'debit', 'is_postable' => true, 'parent' => '1000'],
                    ['code' => '1200', 'name' => 'Accounts Receivable', 'type' => 'asset', 'normal_side' => 'debit', 'is_postable' => true, 'parent' => '1000'],
                    ['code' => '1300', 'name' => 'Inventory', 'type' => 'asset', 'normal_side' => 'debit', 'is_postable' => true, 'parent' => '1000'],
                    ['code' => '2000', 'name' => 'Liabilities', 'type' => 'liability', 'normal_side' => 'credit', 'is_postable' => false],
                    ['code' => '2100', 'name' => 'Accounts Payable', 'type' => 'liability', 'normal_side' => 'credit', 'is_postable' => true, 'parent' => '2000'],
                    ['code' => '2200', 'name' => 'VAT Payable', 'type' => 'liability', 'normal_side' => 'credit', 'is_postable' => true, 'parent' => '2000'],
                    ['code' => '3000', 'name' => 'Equity', 'type' => 'equity', 'normal_side' => 'credit', 'is_postable' => false],
                    ['code' => '3100', 'name' => 'Owner Equity', 'type' => 'equity', 'normal_side' => 'credit', 'is_postable' => true, 'parent' => '3000'],
                    ['code' => '4000', 'name' => 'Revenue', 'type' => 'revenue', 'normal_side' => 'credit', 'is_postable' => false],
                    ['code' => '4100', 'name' => 'Sales', 'type' => 'revenue', 'normal_side' => 'credit', 'is_postable' => true, 'parent' => '4000'],
                    ['code' => '5000', 'name' => 'Expenses', 'type' => 'expense', 'normal_side' => 'debit', 'is_postable' => false],
                    ['code' => '5100', 'name' => 'Cost of Goods Sold', 'type' => 'expense', 'normal_side' => 'debit', 'is_postable' => true, 'parent' => '5000'],
                ]),
            ]
        );
    }
}
