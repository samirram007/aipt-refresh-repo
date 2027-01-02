<?php

namespace App\Modules\BaseModules\v1\EmployeeGroup\Facades;

use App\Modules\BaseModules\v1\EmployeeGroup\Contracts\EmployeeGroupServiceInterface;
use Illuminate\Support\Facades\Facade;

class EmployeeGroupFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return EmployeeGroupServiceInterface::class;
    }
}
