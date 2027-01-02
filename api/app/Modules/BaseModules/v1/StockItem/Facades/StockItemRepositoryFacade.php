<?php

namespace App\Modules\BaseModules\v1\StockItem\Facades;

use App\Modules\BaseModules\v1\StockItem\Contracts\StockItemRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockItemRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemRepositoryInterface::class;
    }
}
