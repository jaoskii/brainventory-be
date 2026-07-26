<?php

namespace App\Models\Concerns;

use App\Tenancy\TenantContext;

trait UsesTenantConnection
{
    public function initializeUsesTenantConnection(): void
    {
        $this->connection = 'tenant';
    }

    public static function bootUsesTenantConnection(): void
    {
        TenantContext::assertBound();
    }

    public function getConnectionName(): ?string
    {
        TenantContext::assertBound();

        return 'tenant';
    }
}
