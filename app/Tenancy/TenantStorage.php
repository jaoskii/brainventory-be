<?php

namespace App\Tenancy;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

class TenantStorage
{
    public static function diskName(): string
    {
        $tenant = TenantContext::assertBound();

        return "tenant_{$tenant->slug}";
    }

    public static function root(): string
    {
        $tenant = TenantContext::assertBound();

        return storage_path("app/tenants/{$tenant->slug}");
    }

    public static function disk(): Filesystem
    {
        $name = self::diskName();

        config([
            "filesystems.disks.{$name}" => [
                'driver' => 'local',
                'root' => self::root(),
                'throw' => false,
                'report' => false,
            ],
        ]);

        return Storage::disk($name);
    }
}
