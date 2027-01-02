<?php

namespace App\Modules\BaseModules\v1\StockItemBatch\Facades;

use App\Modules\BaseModules\v1\StockItemBatch\Contracts\StockItemBatchServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockItemBatchFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemBatchServiceInterface::class;
    }
}
