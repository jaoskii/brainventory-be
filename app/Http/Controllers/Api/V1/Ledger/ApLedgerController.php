<?php

namespace App\Http\Controllers\Api\V1\Ledger;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Legacy: universe-aims AP module + backend/models/Apledger.php +
 * Webproc::main_List_of_SupplierAP (coa alias LIKE 'AP%').
 */
class ApLedgerController extends ApiController
{
    /** Supplier AP balances. */
    public function index(Request $request): JsonResponse
    {
        return $this->ok([]);
    }

    /** Single supplier subsidiary ledger. */
    public function bySupplier(string $supplier): JsonResponse
    {
        return $this->notImplemented("AP ledger for supplier ({$supplier})");
    }

    /** AP aging buckets. */
    public function aging(Request $request): JsonResponse
    {
        return $this->notImplemented('AP aging');
    }
}
