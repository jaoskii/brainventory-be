<?php

namespace Tests;

use App\Models\Core\Tenant;
use App\Tenancy\TenantContext;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function tearDown(): void
    {
        TenantContext::clear();

        parent::tearDown();
    }

    protected function actingAsTenant(Tenant $tenant): static
    {
        TenantContext::bind($tenant);

        return $this;
    }

    protected function makeTenant(array $attributes = []): Tenant
    {
        return new Tenant(array_merge([
            'id' => 1,
            'slug' => 'demo',
            'name' => 'Demo Tenant',
            'db_name' => 'bv_demo',
            'status' => 'active',
        ], $attributes));
    }
}
