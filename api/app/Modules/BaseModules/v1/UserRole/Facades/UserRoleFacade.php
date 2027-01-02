<?php

namespace App\Modules\BaseModules\v1\UserRole\Facades;

use App\Modules\BaseModules\v1\UserRole\Contracts\UserRoleServiceInterface;
use Illuminate\Support\Facades\Facade;

class UserRoleFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return UserRoleServiceInterface::class;
    }
}
