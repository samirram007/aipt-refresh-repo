<?php

namespace App\Modules\BaseModules\v1\FiscalYear\Facades;

use App\Modules\BaseModules\v1\FiscalYear\Contracts\FiscalYearRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class FiscalYearRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return FiscalYearRepositoryInterface::class;
    }
}
