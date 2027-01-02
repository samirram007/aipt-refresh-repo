<?php

namespace App\Modules\BaseModules\v1\StockCategory\Facades;

use App\Modules\BaseModules\v1\StockCategory\Contracts\StockCategoryServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockCategoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockCategoryServiceInterface::class;
    }
}
