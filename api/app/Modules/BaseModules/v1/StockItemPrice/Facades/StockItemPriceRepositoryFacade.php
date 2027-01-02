<?php

namespace App\Modules\BaseModules\v1\StockItemPrice\Facades;

use App\Modules\BaseModules\v1\StockItemPrice\Contracts\StockItemPriceRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockItemPriceRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemPriceRepositoryInterface::class;
    }
}
