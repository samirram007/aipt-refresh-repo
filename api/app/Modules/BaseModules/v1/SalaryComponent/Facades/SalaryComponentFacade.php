<?php

namespace App\Modules\BaseModules\v1\SalaryComponent\Facades;

use App\Modules\BaseModules\v1\SalaryComponent\Contracts\SalaryComponentServiceInterface;
use Illuminate\Support\Facades\Facade;

class SalaryComponentFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SalaryComponentServiceInterface::class;
    }
}
