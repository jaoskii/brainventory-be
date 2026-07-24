<?php

namespace App\Http\Controllers\Api\V1\Transaction;

use App\Http\Controllers\Api\V1\CrudStubController;
use Illuminate\Http\JsonResponse;

class ReceivingOrderController extends CrudStubController
{
    protected string $feature = 'Receiving order';

    public function post(int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} post ({$id})");
    }

    public function unpost(int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} unpost ({$id})");
    }
}
