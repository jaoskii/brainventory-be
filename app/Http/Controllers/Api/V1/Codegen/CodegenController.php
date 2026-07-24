<?php

namespace App\Http\Controllers\Api\V1\Codegen;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Mirrors FE CodegenApiService (src/app/core/codegen-api.service.ts):
 *   GET  /api/v1/codegen/config            full codegen config
 *   GET  /api/v1/codegen/config/{module}   per-module config
 *   POST /api/v1/codegen/generate          generate next document code
 *
 * Legacy equivalents: docprefix / companyprefix / transnum in universe-aims.
 */
class CodegenController extends ApiController
{
    public function config(): JsonResponse
    {
        return $this->ok([]);
    }

    public function moduleConfig(string $module): JsonResponse
    {
        return $this->notImplemented("Codegen module config ({$module})");
    }

    public function generate(Request $request): JsonResponse
    {
        return $this->notImplemented('Codegen generate');
    }
}
