<?php

namespace App\Modules\BaseModules\v1\StockGroup\Facades;

use App\Modules\BaseModules\v1\StockGroup\Contracts\StockGroupServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockGroupFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockGroupServiceInterface::class;
    }
}
