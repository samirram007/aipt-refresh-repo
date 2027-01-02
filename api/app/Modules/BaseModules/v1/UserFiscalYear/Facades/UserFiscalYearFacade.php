<?php

namespace App\Modules\BaseModules\v1\UserFiscalYear\Facades;

use App\Modules\BaseModules\v1\UserFiscalYear\Contracts\UserFiscalYearServiceInterface;
use Illuminate\Support\Facades\Facade;

class UserFiscalYearFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return UserFiscalYearServiceInterface::class;
    }
}
