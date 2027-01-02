<?php

namespace App\Modules\BaseModules\v1\StockItemStorageUnit\Facades;

use App\Modules\BaseModules\v1\StockItemStorageUnit\Contracts\StockItemStorageUnitServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockItemStorageUnitFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemStorageUnitServiceInterface::class;
    }
}
