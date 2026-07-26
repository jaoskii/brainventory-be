<?php

namespace App\Http\Middleware;

use App\Exceptions\TenantNotFound;
use App\Exceptions\TenantSuspended;
use App\Tenancy\TenantContext;
use App\Tenancy\TenantResolver;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function __construct(
        private readonly TenantResolver $resolver,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $this->resolver->resolve($request);

        if ($tenant === null) {
            throw new TenantNotFound;
        }

        if ($tenant->status !== 'active') {
            throw new TenantSuspended;
        }

        TenantContext::bind($tenant);

        return $next($request);
    }
}
