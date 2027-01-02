<?php

namespace App\Modules\TransactionModules\v1\ERP\Facades;

use App\Modules\TransactionModules\v1\ERP\Services\FiscalYearService;
use Illuminate\Support\Facades\Facade;

class FiscalYearFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return FiscalYearService::class;
    }
}
