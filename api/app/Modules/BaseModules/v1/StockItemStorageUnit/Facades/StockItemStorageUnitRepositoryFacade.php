<?php

namespace App\Modules\BaseModules\v1\StockItemStorageUnit\Facades;

use App\Modules\BaseModules\v1\StockItemStorageUnit\Contracts\StockItemStorageUnitRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockItemStorageUnitRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemStorageUnitRepositoryInterface::class;
    }
}
