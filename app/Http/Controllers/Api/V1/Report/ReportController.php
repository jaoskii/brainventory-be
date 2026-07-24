<?php

namespace App\Http\Controllers\Api\V1\Report;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Legacy: universe-aims reports/reportlist modules + Reports.php/Reportsx.php.
 * Registry pattern: each legacy report becomes a keyed definition
 * (params + SQL) ported one at a time into app/Services.
 */
class ReportController extends ApiController
{
    /** Available report definitions (legacy: reportlist / setleft_menu). */
    public function index(): JsonResponse
    {
        return $this->ok([
            // ['key' => 'sales-summary', 'name' => 'Sales Summary', 'params' => ['dateFrom', 'dateTo', 'branch']],
        ]);
    }

    /** Single report definition (params, filters). */
    public function show(string $key): JsonResponse
    {
        return $this->notImplemented("Report definition ({$key})");
    }

    /** Execute a report with params; returns rows (later: xlsx/pdf export). */
    public function run(Request $request, string $key): JsonResponse
    {
        return $this->notImplemented("Report run ({$key})");
    }
}
