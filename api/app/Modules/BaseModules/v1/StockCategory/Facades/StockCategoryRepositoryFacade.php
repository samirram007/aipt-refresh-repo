<?php

namespace App\Modules\BaseModules\v1\StockCategory\Facades;

use App\Modules\BaseModules\v1\StockCategory\Contracts\StockCategoryRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockCategoryRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockCategoryRepositoryInterface::class;
    }
}
