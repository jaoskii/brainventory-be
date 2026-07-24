<?php

namespace App\Http\Controllers\Api\V1\Ledger;

use App\Http\Controllers\Api\V1\CrudStubController;
use Illuminate\Http\JsonResponse;

/**
 * Legacy: universe-aims backend/models/Postdatedchecks.php.
 * clear() marks a PDC as deposited/cleared (legacy status update).
 */
class PostdatedCheckController extends CrudStubController
{
    protected string $feature = 'Postdated check';

    public function clear(int $id): JsonResponse
    {
        return $this->notImplemented("{$this->feature} clear ({$id})");
    }
}
