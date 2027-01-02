<?php

namespace App\Modules\BaseModules\v1\StorageUnit\Facades;

use App\Modules\BaseModules\v1\StorageUnit\Contracts\StorageUnitRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StorageUnitRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StorageUnitRepositoryInterface::class;
    }
}
