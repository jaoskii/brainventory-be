<?php

namespace App\Http\Controllers\Api\V1\Ledger;

use App\Http\Controllers\Api\V1\TransactionStubController;

/**
 * Legacy: universe-aims collection/quickcollect/colltype modules
 * (customer payments applied against AR documents).
 */
class CollectionController extends TransactionStubController
{
    protected string $feature = 'Collection';
}
