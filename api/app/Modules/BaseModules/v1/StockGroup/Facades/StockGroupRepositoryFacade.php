<?php

namespace App\Modules\BaseModules\v1\StockGroup\Facades;

use App\Modules\BaseModules\v1\StockGroup\Contracts\StockGroupRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockGroupRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockGroupRepositoryInterface::class;
    }
}
