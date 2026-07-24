<?php

namespace App\Http\Controllers\Api\V1\Transaction;

use App\Http\Controllers\Api\V1\CrudStubController;
use Illuminate\Http\JsonResponse;

/**
 * Head/detail transaction (legacy: pohead/postock + transnum doc numbering).
 * post/unpost mirror the legacy posting workflow.
 */
class PurchaseOrderController extends CrudStubController
{
    protected string $feature = 'Purchase order';

    public function post(int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} post ({$id})");
    }

    public function unpost(int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} unpost ({$id})");
    }
}
