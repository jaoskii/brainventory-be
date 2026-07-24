<?php

namespace App\Http\Controllers\Api\V1\Stockcard;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Mirrors FE StockcardApiService UOM methods:
 *   POST  /api/v1/stockcard/{stockcard}/uoms
 *   PATCH /api/v1/stockcard/{stockcard}/uoms/{uom}
 */
class StockcardUomController extends ApiController
{
    public function store(Request $request, int $stockcard): JsonResponse
    {
        return $this->notImplemented("Stockcard {$stockcard} UOM create");
    }

    public function update(Request $request, int $stockcard, int $uom): JsonResponse
    {
        return $this->notImplemented("Stockcard {$stockcard} UOM update ({$uom})");
    }
}
