<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;

/**
 * Head/detail document stub with the legacy universe-aims posting workflow
 * (transnum doc numbering, post/unpost toggles postdate).
 */
abstract class TransactionStubController extends CrudStubController
{
    public function post(int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} post ({$id})");
    }

    public function unpost(int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} unpost ({$id})");
    }
}
