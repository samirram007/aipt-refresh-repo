<?php

namespace App\Modules\BaseModules\v1\RolePermission\Facades;

use App\Modules\BaseModules\v1\RolePermission\Contracts\RolePermissionRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class RolePermissionRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return RolePermissionRepositoryInterface::class;
    }
}
