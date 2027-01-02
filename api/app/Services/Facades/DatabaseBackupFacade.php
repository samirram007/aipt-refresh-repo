<?php

namespace App\Services\Facades;

use App\Services\DatabaseBackupService;
use Illuminate\Support\Facades\Facade;

class DatabaseBackupFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DatabaseBackupService::class;
    }
}
