<?php

namespace App\Tenancy;

class TenantCache
{
    public static function key(string $key): string
    {
        $tenant = TenantContext::assertBound();

        return "tenant:{$tenant->id}:{$key}";
    }

    public static function remember(string $key, int|\DateInterval|null $ttl, callable $callback): mixed
    {
        return cache()->remember(self::key($key), $ttl, $callback);
    }

    public static function forget(string $key): bool
    {
        return cache()->forget(self::key($key));
    }
}
