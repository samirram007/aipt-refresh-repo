<?php

namespace App\Modules\BaseModules\v1\StockSummary\Facades;

use App\Modules\BaseModules\v1\StockSummary\Contracts\StockSummaryRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class StockSummaryRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockSummaryRepositoryInterface::class;
    }
}
