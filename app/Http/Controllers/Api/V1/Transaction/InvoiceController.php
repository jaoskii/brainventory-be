<?php

namespace App\Http\Controllers\Api\V1\Transaction;

use App\Http\Controllers\Api\V1\TransactionStubController;

/**
 * Legacy: universe-aims IS module (sales invoice / issuance, stock-out
 * posting into lastock + AR entry).
 */
class InvoiceController extends TransactionStubController
{
    protected string $feature = 'Invoice';
}
