<?php

namespace App\Http\Controllers\Api\V1\Coa;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Mirrors FE CoaApiService (src/app/core/coa-api.service.ts):
 *   GET    /api/v1/coa/tree     full chart-of-accounts tree
 *   GET    /api/v1/coa/{id}     getById
 *   POST   /api/v1/coa          create
 *   PATCH  /api/v1/coa/{id}     update
 *   DELETE /api/v1/coa/{id}     delete
 */
class CoaController extends ApiController
{
    public function tree(): JsonResponse
    {
        // TODO: build nested tree from coa table (acno/parent relationships in legacy schema).
        return $this->ok([]);
    }

    public function show(int $id): JsonResponse
    {
        return $this->notImplemented("COA show ({$id})");
    }

    public function store(Request $request): JsonResponse
    {
        return $this->notImplemented('COA create');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return $this->notImplemented("COA update ({$id})");
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->notImplemented("COA delete ({$id})");
    }
}
