<?php

namespace App\Http\Controllers\Api\V1\Stockcard;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Mirrors FE SubfieldApiService (src/app/core/subfield-api.service.ts):
 *   GET   /api/v1/stockcard/subfields/{type}        list (?search=)
 *   GET   /api/v1/stockcard/subfields/{type}/{id}   getById
 *   POST  /api/v1/stockcard/subfields/{type}        create
 *   PATCH /api/v1/stockcard/subfields/{type}/{id}   update
 *
 * Allowed types match the NestJS implementation being replaced:
 * brand, model, class, location, size, category, group.
 */
class SubfieldController extends ApiController
{
    public const TYPES = ['brand', 'model', 'class', 'location', 'size', 'category', 'group'];

    public function index(Request $request, string $type): JsonResponse
    {
        $this->assertType($type);

        // TODO: query stockcard_{$type} table once legacy SQL schema is analyzed.
        return $this->ok([]);
    }

    public function show(string $type, int $id): JsonResponse
    {
        $this->assertType($type);

        return $this->notImplemented("Subfield {$type} show ({$id})");
    }

    public function store(Request $request, string $type): JsonResponse
    {
        $this->assertType($type);

        return $this->notImplemented("Subfield {$type} create");
    }

    public function update(Request $request, string $type, int $id): JsonResponse
    {
        $this->assertType($type);

        return $this->notImplemented("Subfield {$type} update ({$id})");
    }

    private function assertType(string $type): void
    {
        if (! in_array($type, self::TYPES, true)) {
            throw ValidationException::withMessages([
                'type' => ['Invalid subfield type "'.$type.'". Allowed: '.implode(', ', self::TYPES)],
            ]);
        }
    }
}
