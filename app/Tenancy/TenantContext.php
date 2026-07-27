<?php

namespace App\Tenancy;

use App\Exceptions\TenantNotBound;
use App\Models\Core\Tenant;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TenantContext
{
    private static ?Tenant $current = null;

    public static function bind(Tenant $tenant): void
    {
        self::$current = $tenant;

        Config::set('database.connections.tenant.database', $tenant->db_name);
        DB::purge('tenant');
        DB::reconnect('tenant');
    }

    public static function current(): ?Tenant
    {
        return self::$current;
    }

    public static function assertBound(): Tenant
    {
        if (self::$current === null) {
            throw new TenantNotBound;
        }

        return self::$current;
    }

    public static function runAs(Tenant $tenant, callable $callback): mixed
    {
        $previous = self::$current;

        self::bind($tenant);

        try {
            return $callback();
        } finally {
            if ($previous !== null) {
                self::bind($previous);
            } else {
                self::clear();
            }
        }
    }

    public static function clear(): void
    {
        self::$current = null;

        Config::set('database.connections.tenant.database', null);
        DB::purge('tenant');
    }
}
