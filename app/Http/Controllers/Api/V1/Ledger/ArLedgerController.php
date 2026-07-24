<?php

namespace App\Http\Controllers\Api\V1\Ledger;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Legacy: universe-aims AR module + Webproc::main_List_of_customerAR
 * (lahead/ladetail joined to coa where alias LIKE 'AR%').
 */
class ArLedgerController extends ApiController
{
    /** Customer AR balances (legacy: per-client sum of ladetail.db). */
    public function index(Request $request): JsonResponse
    {
        return $this->ok([]);
    }

    /** Single customer subsidiary ledger / SOA. */
    public function byClient(string $client): JsonResponse
    {
        return $this->notImplemented("AR ledger for client ({$client})");
    }

    /** AR aging buckets (current / 30 / 60 / 90+). */
    public function aging(Request $request): JsonResponse
    {
        return $this->notImplemented('AR aging');
    }
}
