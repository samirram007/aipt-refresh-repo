<?php

namespace App\Modules\BaseModules\v1\StockItemPrice\Facades;

use App\Modules\BaseModules\v1\StockItemPrice\Contracts\StockItemPriceServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockItemPriceFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemPriceServiceInterface::class;
    }
}
