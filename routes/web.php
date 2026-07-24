<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $modules = [
        [
            'name' => 'Auth', 'fe' => '/login, /forgot-password, /change-password', 'ready' => true,
            'routes' => [
                ['POST', '/api/v1/auth/register'], ['POST', '/api/v1/auth/login'],
                ['POST', '/api/v1/auth/logout'], ['POST', '/api/v1/auth/refresh'],
                ['GET', '/api/v1/auth/me'], ['POST', '/api/v1/auth/forgot-password'],
                ['POST', '/api/v1/auth/change-password'],
            ],
        ],
        [
            'name' => 'Dashboard', 'fe' => '/dashboard', 'ready' => true,
            'routes' => [['GET', '/api/v1/dashboard/summary']],
        ],
        [
            'name' => 'Stockcard', 'fe' => '/dashboard/stockcard', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/stockcard'], ['POST', '/api/v1/stockcard'],
                ['GET', '/api/v1/stockcard/{id}'], ['GET', '/api/v1/stockcard/barcode/{barcode}'],
                ['PATCH', '/api/v1/stockcard/{id}'], ['DELETE', '/api/v1/stockcard/{id}'],
                ['PATCH', '/api/v1/stockcard/{id}/prices/{priceId}'],
                ['POST', '/api/v1/stockcard/{id}/uoms'], ['PATCH', '/api/v1/stockcard/{id}/uoms/{uomId}'],
            ],
        ],
        [
            'name' => 'Stockcard Subfields', 'fe' => '/dashboard/stockcard (modals)', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/stockcard/subfields/{type}'], ['POST', '/api/v1/stockcard/subfields/{type}'],
                ['GET', '/api/v1/stockcard/subfields/{type}/{id}'], ['PATCH', '/api/v1/stockcard/subfields/{type}/{id}'],
            ],
        ],
        [
            'name' => 'Chart of Accounts', 'fe' => '/dashboard/coa', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/coa/tree'], ['GET', '/api/v1/coa/{id}'], ['POST', '/api/v1/coa'],
                ['PATCH', '/api/v1/coa/{id}'], ['DELETE', '/api/v1/coa/{id}'],
            ],
        ],
        [
            'name' => 'Codegen', 'fe' => '(document numbering, all modules)', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/codegen/config'], ['GET', '/api/v1/codegen/config/{module}'],
                ['POST', '/api/v1/codegen/generate'],
            ],
        ],
        [
            'name' => 'Customers', 'fe' => '/dashboard/customer', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/customers'], ['POST', '/api/v1/customers'], ['GET', '/api/v1/customers/{id}'],
                ['PATCH', '/api/v1/customers/{id}'], ['DELETE', '/api/v1/customers/{id}'],
            ],
        ],
        [
            'name' => 'Suppliers', 'fe' => '/dashboard/supplier', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/suppliers'], ['POST', '/api/v1/suppliers'], ['GET', '/api/v1/suppliers/{id}'],
                ['PATCH', '/api/v1/suppliers/{id}'], ['DELETE', '/api/v1/suppliers/{id}'],
            ],
        ],
        [
            'name' => 'Warehouses', 'fe' => '/dashboard/warehouses', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/warehouses'], ['POST', '/api/v1/warehouses'], ['GET', '/api/v1/warehouses/{id}'],
                ['PATCH', '/api/v1/warehouses/{id}'], ['DELETE', '/api/v1/warehouses/{id}'],
            ],
        ],
        [
            'name' => 'Purchase Orders', 'fe' => '/dashboard/purchase-order', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/purchase-orders'], ['POST', '/api/v1/purchase-orders'],
                ['GET', '/api/v1/purchase-orders/{id}'], ['PATCH', '/api/v1/purchase-orders/{id}'],
                ['DELETE', '/api/v1/purchase-orders/{id}'],
                ['POST', '/api/v1/purchase-orders/{id}/post'], ['POST', '/api/v1/purchase-orders/{id}/unpost'],
            ],
        ],
        [
            'name' => 'Receiving Orders', 'fe' => '/dashboard/receiving-order', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/receiving-orders'], ['POST', '/api/v1/receiving-orders'],
                ['GET', '/api/v1/receiving-orders/{id}'], ['PATCH', '/api/v1/receiving-orders/{id}'],
                ['DELETE', '/api/v1/receiving-orders/{id}'],
                ['POST', '/api/v1/receiving-orders/{id}/post'], ['POST', '/api/v1/receiving-orders/{id}/unpost'],
            ],
        ],
        [
            'name' => 'Sales Orders', 'fe' => '/dashboard/sales-order', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/sales-orders'], ['POST', '/api/v1/sales-orders'],
                ['GET', '/api/v1/sales-orders/{id}'], ['PATCH', '/api/v1/sales-orders/{id}'],
                ['DELETE', '/api/v1/sales-orders/{id}'],
                ['POST', '/api/v1/sales-orders/{id}/post'], ['POST', '/api/v1/sales-orders/{id}/unpost'],
            ],
        ],
        [
            'name' => 'Sales Journals', 'fe' => '/dashboard/sales-journal', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/sales-journals'], ['POST', '/api/v1/sales-journals'],
                ['GET', '/api/v1/sales-journals/{id}'], ['PATCH', '/api/v1/sales-journals/{id}'],
                ['DELETE', '/api/v1/sales-journals/{id}'],
                ['POST', '/api/v1/sales-journals/{id}/post'], ['POST', '/api/v1/sales-journals/{id}/unpost'],
            ],
        ],
        [
            'name' => 'Terms / Employees / Branches', 'fe' => '(masterfiles — FE pages pending)', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/terms'], ['GET', '/api/v1/employees'], ['GET', '/api/v1/branches'],
                ['POST', '/api/v1/{terms|employees|branches}'], ['PATCH', '/api/v1/{...}/{id}'], ['DELETE', '/api/v1/{...}/{id}'],
            ],
        ],
        [
            'name' => 'Users & Access', 'fe' => '(admin — FE pages pending)', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/users'], ['POST', '/api/v1/users'], ['PATCH', '/api/v1/users/{id}'],
                ['GET', '/api/v1/users/{id}/access'], ['PUT', '/api/v1/users/{id}/access'],
            ],
        ],
        [
            'name' => 'AR / AP Ledger', 'fe' => '(legacy AR/AP modules)', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/ar-ledger'], ['GET', '/api/v1/ar-ledger/aging'], ['GET', '/api/v1/ar-ledger/{client}'],
                ['GET', '/api/v1/ap-ledger'], ['GET', '/api/v1/ap-ledger/aging'], ['GET', '/api/v1/ap-ledger/{supplier}'],
            ],
        ],
        [
            'name' => 'Collections & PDC', 'fe' => '(legacy collection/quickcollect)', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/collections'], ['POST', '/api/v1/collections/{id}/post'],
                ['GET', '/api/v1/postdated-checks'], ['PATCH', '/api/v1/postdated-checks/{id}/clear'],
            ],
        ],
        [
            'name' => 'General Journal', 'fe' => '(legacy GJ module)', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/general-journals'], ['POST', '/api/v1/general-journals'],
                ['POST', '/api/v1/general-journals/{id}/post'], ['POST', '/api/v1/general-journals/{id}/unpost'],
            ],
        ],
        [
            'name' => 'Quotations / Invoices', 'fe' => '(legacy quotation + IS modules)', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/quotations'], ['POST', '/api/v1/quotations/{id}/post'],
                ['GET', '/api/v1/invoices'], ['POST', '/api/v1/invoices/{id}/post'],
            ],
        ],
        [
            'name' => 'Stock Transfers / Adjustments', 'fe' => '(legacy TR/inout modules)', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/stock-transfers'], ['POST', '/api/v1/stock-transfers/{id}/post'],
                ['GET', '/api/v1/inventory-adjustments'], ['POST', '/api/v1/inventory-adjustments/{id}/post'],
            ],
        ],
        [
            'name' => 'Reports', 'fe' => '(legacy reports/reportlist registry)', 'ready' => false,
            'routes' => [
                ['GET', '/api/v1/reports'], ['GET', '/api/v1/reports/{key}'], ['POST', '/api/v1/reports/{key}/run'],
            ],
        ],
    ];

    return view('welcome', ['modules' => $modules]);
});
