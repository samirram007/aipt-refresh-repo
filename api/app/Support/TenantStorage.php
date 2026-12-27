<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

/**
 * Provides an isolated local filesystem root for each tenant.
 */
class TenantStorage
{
    public const DISK = 'tenant';

    public static function configure(?string $tenantId): string
    {
        $segment = preg_match('/^[A-Za-z0-9_-]{1,64}$/', (string) $tenantId)
            ? (string) $tenantId
            : 'default';

        Config::set('filesystems.disks.'.self::DISK, [
            'driver' => 'local',
            'root' => storage_path('app/tenants/'.$segment),
            'throw' => false,
            'report' => false,
        ]);

        Storage::forgetDisk(self::DISK);

        return self::DISK;
    }

    public static function disk(): Filesystem
    {
        return Storage::disk(self::DISK);
    }

    public static function reset(): void
    {
        Storage::forgetDisk(self::DISK);
    }
}
