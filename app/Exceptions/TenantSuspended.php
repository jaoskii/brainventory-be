<?php

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

class TenantSuspended extends HttpException
{
    public function __construct()
    {
        parent::__construct(403, 'Tenant is not active.');
    }
}
