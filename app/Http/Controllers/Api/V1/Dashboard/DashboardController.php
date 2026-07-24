<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;

/**
 * Backs the FE dashboard-landing page (stat cards + recent transactions).
 */
class DashboardController extends ApiController
{
    public function summary(): JsonResponse
    {
        return $this->ok([
            'stats' => [
                'stockcards' => 0,
                'customers' => 0,
                'suppliers' => 0,
                'openPurchaseOrders' => 0,
            ],
            'recentTransactions' => [],
        ]);
    }
}
