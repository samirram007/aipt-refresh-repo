<?php

namespace App\Modules\BaseModules\v1\StockItemBrand\Facades;

use App\Modules\BaseModules\v1\StockItemBrand\Contracts\StockItemBrandRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockItemBrandRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemBrandRepositoryInterface::class;
    }
}
