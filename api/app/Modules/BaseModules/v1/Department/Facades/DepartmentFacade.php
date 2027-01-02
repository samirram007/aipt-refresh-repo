<?php

namespace App\Modules\BaseModules\v1\Department\Facades;

use App\Modules\BaseModules\v1\Department\Contracts\DepartmentServiceInterface;
use Illuminate\Support\Facades\Facade;

class DepartmentFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DepartmentServiceInterface::class;
    }
}
