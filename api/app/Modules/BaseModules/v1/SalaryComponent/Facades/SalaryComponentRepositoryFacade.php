<?php

namespace App\Modules\BaseModules\v1\SalaryComponent\Facades;

use App\Modules\BaseModules\v1\SalaryComponent\Contracts\SalaryComponentRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class SalaryComponentRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SalaryComponentRepositoryInterface::class;
    }
}
