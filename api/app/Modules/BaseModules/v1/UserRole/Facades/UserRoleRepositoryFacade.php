<?php

namespace App\Modules\BaseModules\v1\UserRole\Facades;

use App\Modules\BaseModules\v1\UserRole\Contracts\UserRoleRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class UserRoleRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return UserRoleRepositoryInterface::class;
    }
}
