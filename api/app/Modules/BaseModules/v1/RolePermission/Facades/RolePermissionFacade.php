<?php

namespace App\Modules\BaseModules\v1\RolePermission\Facades;

use App\Modules\BaseModules\v1\RolePermission\Contracts\RolePermissionServiceInterface;
use Illuminate\Support\Facades\Facade;

class RolePermissionFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return RolePermissionServiceInterface::class;
    }
}
