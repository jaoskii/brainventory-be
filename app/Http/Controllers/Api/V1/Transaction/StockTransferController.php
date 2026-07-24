<?php

namespace App\Http\Controllers\Api\V1\Transaction;

use App\Http\Controllers\Api\V1\TransactionStubController;

/**
 * Legacy: universe-aims TR/TS/transform modules (warehouse-to-warehouse
 * or branch-to-branch stock movement).
 */
class StockTransferController extends TransactionStubController
{
    protected string $feature = 'Stock transfer';
}
