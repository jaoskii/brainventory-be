<?php

namespace App\Http\Controllers\Api\V1\Ledger;

use App\Http\Controllers\Api\V1\TransactionStubController;

/**
 * Legacy: universe-aims GJ module (lahead/ladetail journal entries,
 * balanced debit/credit lines against coa.acno).
 */
class GeneralJournalController extends TransactionStubController
{
    protected string $feature = 'General journal';
}
