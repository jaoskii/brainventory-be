<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\CrudStubController;

/**
 * Legacy: universe-aims backend/models/Users.php + Profile.php.
 */
class UserController extends CrudStubController
{
    protected string $feature = 'User';
}
