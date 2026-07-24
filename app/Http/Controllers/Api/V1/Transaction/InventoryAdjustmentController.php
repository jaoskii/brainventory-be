<?php

namespace App\Http\Controllers\Api\V1\Transaction;

use App\Http\Controllers\Api\V1\TransactionStubController;

/**
 * Legacy: universe-aims inout/reject/changeitem modules (quantity and
 * cost adjustments against lastock).
 */
class InventoryAdjustmentController extends TransactionStubController
{
    protected string $feature = 'Inventory adjustment';
}
