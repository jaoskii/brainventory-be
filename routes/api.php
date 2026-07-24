<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Coa\CoaController;
use App\Http\Controllers\Api\V1\Codegen\CodegenController;
use App\Http\Controllers\Api\V1\Dashboard\DashboardController;
use App\Http\Controllers\Api\V1\Masterfile\CustomerController;
use App\Http\Controllers\Api\V1\Masterfile\SupplierController;
use App\Http\Controllers\Api\V1\Masterfile\WarehouseController;
use App\Http\Controllers\Api\V1\Stockcard\StockcardController;
use App\Http\Controllers\Api\V1\Stockcard\StockcardPriceController;
use App\Http\Controllers\Api\V1\Stockcard\StockcardUomController;
use App\Http\Controllers\Api\V1\Stockcard\SubfieldController;
use App\Http\Controllers\Api\V1\Transaction\PurchaseOrderController;
use App\Http\Controllers\Api\V1\Transaction\ReceivingOrderController;
use App\Http\Controllers\Api\V1\Transaction\SalesJournalController;
use App\Http\Controllers\Api\V1\Transaction\SalesOrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API v1 — mirrors brainventory Angular FE service contracts
|--------------------------------------------------------------------------
| Base URL expected by FE: {environment.apiUrl}/v1/...  (apiUrl ends in /api)
| Run `php artisan serve --port=3000` so the FE dev env (localhost:3000/api)
| works without changes.
*/

Route::prefix('v1')->group(function () {

    // ---- Auth (public) ----
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    });

    // ---- Auth (requires token) ----
    Route::prefix('auth')->middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('change-password', [AuthController::class, 'changePassword']);
    });

    // NOTE: protect the groups below with ->middleware('auth:sanctum')
    // once the FE login flow is wired up. Left open for scaffold testing.

    // ---- Dashboard ----
    Route::get('dashboard/summary', [DashboardController::class, 'summary']);

    // ---- Stockcard subfields (must be declared before stockcard/{id}) ----
    Route::prefix('stockcard/subfields')->group(function () {
        Route::get('{type}', [SubfieldController::class, 'index']);
        Route::post('{type}', [SubfieldController::class, 'store']);
        Route::get('{type}/{id}', [SubfieldController::class, 'show'])->whereNumber('id');
        Route::patch('{type}/{id}', [SubfieldController::class, 'update'])->whereNumber('id');
    });

    // ---- Stockcard ----
    Route::prefix('stockcard')->group(function () {
        Route::get('/', [StockcardController::class, 'index']);
        Route::post('/', [StockcardController::class, 'store']);
        Route::get('barcode/{barcode}', [StockcardController::class, 'showByBarcode']);
        Route::get('{id}', [StockcardController::class, 'show'])->whereNumber('id');
        Route::patch('{id}', [StockcardController::class, 'update'])->whereNumber('id');
        Route::delete('{id}', [StockcardController::class, 'destroy'])->whereNumber('id');

        Route::patch('{stockcard}/prices/{price}', [StockcardPriceController::class, 'update'])
            ->whereNumber('stockcard')->whereNumber('price');
        Route::post('{stockcard}/uoms', [StockcardUomController::class, 'store'])
            ->whereNumber('stockcard');
        Route::patch('{stockcard}/uoms/{uom}', [StockcardUomController::class, 'update'])
            ->whereNumber('stockcard')->whereNumber('uom');
    });

    // ---- Chart of Accounts ----
    Route::prefix('coa')->group(function () {
        Route::get('tree', [CoaController::class, 'tree']);
        Route::post('/', [CoaController::class, 'store']);
        Route::get('{id}', [CoaController::class, 'show'])->whereNumber('id');
        Route::patch('{id}', [CoaController::class, 'update'])->whereNumber('id');
        Route::delete('{id}', [CoaController::class, 'destroy'])->whereNumber('id');
    });

    // ---- Codegen (document numbering) ----
    Route::prefix('codegen')->group(function () {
        Route::get('config', [CodegenController::class, 'config']);
        Route::get('config/{module}', [CodegenController::class, 'moduleConfig']);
        Route::post('generate', [CodegenController::class, 'generate']);
    });

    // ---- Masterfiles ----
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('suppliers', SupplierController::class);
    Route::apiResource('warehouses', WarehouseController::class);

    // ---- Transactions (head/detail docs with post/unpost workflow) ----
    foreach ([
        'purchase-orders' => PurchaseOrderController::class,
        'receiving-orders' => ReceivingOrderController::class,
        'sales-orders' => SalesOrderController::class,
        'sales-journals' => SalesJournalController::class,
    ] as $uri => $controller) {
        Route::apiResource($uri, $controller)->parameters([$uri => 'id']);
        Route::post("{$uri}/{id}/post", [$controller, 'post'])->whereNumber('id');
        Route::post("{$uri}/{id}/unpost", [$controller, 'unpost'])->whereNumber('id');
    }
});
