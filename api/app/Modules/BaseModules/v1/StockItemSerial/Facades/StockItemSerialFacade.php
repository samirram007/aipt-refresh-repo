<?php

namespace App\Modules\BaseModules\v1\StockItemSerial\Facades;

use App\Modules\BaseModules\v1\StockItemSerial\Contracts\StockItemSerialServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockItemSerialFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemSerialServiceInterface::class;
    }
}
