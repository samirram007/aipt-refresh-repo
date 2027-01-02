<?php

namespace App\Modules\BaseModules\v1\StockUnit\Facades;

use App\Modules\BaseModules\v1\StockUnit\Contracts\StockUnitRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockUnitRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockUnitRepositoryInterface::class;
    }
}
