<?php

namespace App\Modules\BaseModules\v1\EmployeeGroup\Facades;

use App\Modules\BaseModules\v1\EmployeeGroup\Contracts\EmployeeGroupRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class EmployeeGroupRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return EmployeeGroupRepositoryInterface::class;
    }
}
