<?php

namespace App\Exceptions;

use RuntimeException;

class TenantNotBound extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('No tenant is bound. The tenant connection cannot be used.');
    }
}
