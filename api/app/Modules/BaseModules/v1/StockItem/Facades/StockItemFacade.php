<?php

namespace App\Modules\BaseModules\v1\StockItem\Facades;

use App\Modules\BaseModules\v1\StockItem\Contracts\StockItemServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockItemFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemServiceInterface::class;
    }
}
