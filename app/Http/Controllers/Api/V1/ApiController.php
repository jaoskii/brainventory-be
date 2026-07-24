<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

abstract class ApiController extends Controller
{
    protected function ok(mixed $data = null, int $status = 200): JsonResponse
    {
        return response()->json(['data' => $data], $status);
    }

    protected function paginated(array $rows, int $total, int $page, int $pageSize): JsonResponse
    {
        return response()->json([
            'data' => $rows,
            'meta' => [
                'total' => $total,
                'page' => $page,
                'pageSize' => $pageSize,
            ],
        ]);
    }

    protected function notImplemented(string $feature): JsonResponse
    {
        return response()->json([
            'message' => "{$feature} is scaffolded but not implemented yet. Awaiting legacy SQL analysis.",
        ], 501);
    }
}
