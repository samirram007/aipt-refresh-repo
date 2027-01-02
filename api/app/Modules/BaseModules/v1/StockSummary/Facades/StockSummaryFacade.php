<?php

namespace App\Modules\BaseModules\v1\StockSummary\Facades;

use App\Modules\BaseModules\v1\StockSummary\Contracts\StockSummaryServiceInterface;
use Illuminate\Support\Facades\Facade;

class StockSummaryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StockSummaryServiceInterface::class;
    }
}
