<?php

namespace App\Modules\BaseModules\v1\Employee\Facades;

use App\Modules\BaseModules\v1\Employee\Contracts\EmployeeServiceInterface;
use Illuminate\Support\Facades\Facade;

class EmployeeFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return EmployeeServiceInterface::class;
    }
}
