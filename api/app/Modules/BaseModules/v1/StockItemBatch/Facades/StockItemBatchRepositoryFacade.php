<?php

namespace App\Modules\BaseModules\v1\StockItemBatch\Facades;

use App\Modules\BaseModules\v1\StockItemBatch\Contracts\StockItemBatchRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockItemBatchRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockItemBatchRepositoryInterface::class;
    }
}
