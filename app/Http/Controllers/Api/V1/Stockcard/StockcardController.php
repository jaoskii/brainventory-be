<?php

namespace App\Http\Controllers\Api\V1\Stockcard;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Mirrors FE StockcardApiService (src/app/core/stockcard-api.service.ts):
 *   GET    /api/v1/stockcard                 list (paginated: ?page=&pageSize=&search=)
 *   GET    /api/v1/stockcard/{id}            getById
 *   GET    /api/v1/stockcard/barcode/{code}  getByBarcode
 *   POST   /api/v1/stockcard                 create
 *   PATCH  /api/v1/stockcard/{id}            update
 *   DELETE /api/v1/stockcard/{id}            delete
 */
class StockcardController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $page = (int) $request->query('page', 1);
        $pageSize = (int) $request->query('pageSize', 20);

        // TODO: replace with Eloquent query once legacy SQL schema is analyzed.
        return $this->paginated([], 0, $page, $pageSize);
    }

    public function show(int $id): JsonResponse
    {
        return $this->notImplemented("Stockcard show ({$id})");
    }

    public function showByBarcode(string $barcode): JsonResponse
    {
        return $this->notImplemented("Stockcard by barcode ({$barcode})");
    }

    public function store(Request $request): JsonResponse
    {
        return $this->notImplemented('Stockcard create');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return $this->notImplemented("Stockcard update ({$id})");
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->notImplemented("Stockcard delete ({$id})");
    }
}
