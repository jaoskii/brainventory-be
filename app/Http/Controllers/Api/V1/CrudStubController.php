<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Shared stub for modules whose FE page exists but whose API contract
 * is not final yet (pending legacy universe-aims SQL analysis).
 * Subclasses set $feature; routes get a standard REST surface.
 */
abstract class CrudStubController extends ApiController
{
    protected string $feature = 'Resource';

    public function index(Request $request): JsonResponse
    {
        $page = (int) $request->query('page', 1);
        $pageSize = (int) $request->query('pageSize', 20);

        return $this->paginated([], 0, $page, $pageSize);
    }

    public function show(int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} show ({$id})");
    }

    public function store(Request $request): JsonResponse
    {
        return $this->notImplemented("{$this->feature} create");
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} update ({$id})");
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} delete ({$id})");
    }
}
