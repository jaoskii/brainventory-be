<?php

namespace App\Http\Controllers\Api\V1\Transaction;

use App\Http\Controllers\Api\V1\CrudStubController;
use Illuminate\Http\JsonResponse;

class SalesJournalController extends CrudStubController
{
    protected string $feature = 'Sales journal';

    public function post(int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} post ({$id})");
    }

    public function unpost(int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} unpost ({$id})");
    }
}
