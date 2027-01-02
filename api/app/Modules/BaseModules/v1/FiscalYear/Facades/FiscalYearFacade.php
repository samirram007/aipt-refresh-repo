<?php

namespace App\Modules\BaseModules\v1\FiscalYear\Facades;

use App\Modules\BaseModules\v1\FiscalYear\Contracts\FiscalYearServiceInterface;
use Illuminate\Support\Facades\Facade;

class FiscalYearFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return FiscalYearServiceInterface::class;
    }
}
