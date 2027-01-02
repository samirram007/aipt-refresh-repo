<?php

namespace App\Modules\BaseModules\v1\StorageUnit\Facades;

use App\Modules\BaseModules\v1\StorageUnit\Contracts\StorageUnitServiceInterface;
use Illuminate\Support\Facades\Facade;

class StorageUnitFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StorageUnitServiceInterface::class;
    }
}
