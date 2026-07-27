<?php

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

class TenantNotFound extends HttpException
{
    public function __construct()
    {
        parent::__construct(404, 'Tenant not found.');
    }
}
