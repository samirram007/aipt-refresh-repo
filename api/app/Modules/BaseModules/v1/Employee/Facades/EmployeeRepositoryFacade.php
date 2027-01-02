<?php

namespace App\Modules\BaseModules\v1\Employee\Facades;

use App\Modules\BaseModules\v1\Employee\Contracts\EmployeeRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class EmployeeRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return EmployeeRepositoryInterface::class;
    }
}
