<?php

namespace App\Modules\BaseModules\v1\UserFiscalYear\Facades;

use App\Modules\BaseModules\v1\UserFiscalYear\Contracts\UserFiscalYearRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class UserFiscalYearRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return UserFiscalYearRepositoryInterface::class;
    }
}
