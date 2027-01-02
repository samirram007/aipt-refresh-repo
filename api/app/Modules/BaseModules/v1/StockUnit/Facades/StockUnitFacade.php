<?php

namespace App\Modules\BaseModules\v1\StockUnit\Facades;

use App\Modules\BaseModules\v1\StockUnit\Contracts\StockUnitServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockUnitFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockUnitServiceInterface::class;
    }
}
