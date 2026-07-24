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
    ];

    return view('welcome', ['modules' => $modules]);
});
