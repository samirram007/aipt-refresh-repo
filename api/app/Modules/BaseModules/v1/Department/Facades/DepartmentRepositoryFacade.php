<?php

namespace App\Modules\BaseModules\v1\Department\Facades;

use App\Modules\BaseModules\v1\Department\Contracts\DepartmentRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class DepartmentRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DepartmentRepositoryInterface::class;
    }
}
