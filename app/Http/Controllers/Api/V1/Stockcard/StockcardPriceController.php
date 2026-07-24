<?php

namespace App\Http\Controllers\Api\V1\Stockcard;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Mirrors FE StockcardApiService price methods:
 *   PATCH /api/v1/stockcard/{stockcard}/prices/{price}
 */
class StockcardPriceController extends ApiController
{
    public function update(Request $request, int $stockcard, int $price): JsonResponse
    {
        return $this->notImplemented("Stockcard {$stockcard} price update ({$price})");
    }
}
