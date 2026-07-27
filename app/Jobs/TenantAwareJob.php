<?php

namespace App\Jobs;

use App\Models\Core\Tenant;
use App\Tenancy\TenantContext;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

abstract class TenantAwareJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $tenantId,
    ) {}

    public function handle(): void
    {
        $tenant = Tenant::query()->findOrFail($this->tenantId);

        TenantContext::bind($tenant);

        $this->handleForTenant();
    }

    abstract protected function handleForTenant(): void;
}
