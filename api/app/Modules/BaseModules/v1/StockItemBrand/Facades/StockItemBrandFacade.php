<?php

namespace App\Modules\BaseModules\v1\StockItemBrand\Facades;

use App\Modules\BaseModules\v1\StockItemBrand\Contracts\StockItemBrandServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockItemBrandFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemBrandServiceInterface::class;
    }
}
