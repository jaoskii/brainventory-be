<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Legacy: universe-aims backend/models/UserAccess.php + useraccess module.
 * Per-user module/action permission matrix (legacy actionVerifyaccess pattern).
 */
class UserAccessController extends ApiController
{
    public function show(int $user): JsonResponse
    {
        return $this->notImplemented("User access matrix for user ({$user})");
    }

    public function update(Request $request, int $user): JsonResponse
    {
        return $this->notImplemented("User access update for user ({$user})");
    }
}
