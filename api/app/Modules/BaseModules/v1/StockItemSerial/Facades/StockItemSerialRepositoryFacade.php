<?php

namespace App\Modules\BaseModules\v1\StockItemSerial\Facades;

use App\Modules\BaseModules\v1\StockItemSerial\Contracts\StockItemSerialRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockItemSerialRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemSerialRepositoryInterface::class;
    }
}
