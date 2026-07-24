<?php

namespace App\Http\Controllers\Api\V1\Transaction;

use App\Http\Controllers\Api\V1\TransactionStubController;

/**
 * Head/detail transaction (legacy: pohead/postock + transnum doc numbering).
 */
class PurchaseOrderController extends TransactionStubController
{
    protected string $feature = 'Purchase order';
}
