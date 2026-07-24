<?php

namespace App\Http\Controllers\Api\V1\Transaction;

use App\Http\Controllers\Api\V1\TransactionStubController;

/**
 * Legacy: universe-aims quotation module (pre-SO document).
 */
class QuotationController extends TransactionStubController
{
    protected string $feature = 'Quotation';
}
