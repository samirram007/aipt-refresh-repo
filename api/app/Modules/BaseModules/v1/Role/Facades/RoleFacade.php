<?php

namespace App\Modules\BaseModules\v1\Role\Facades;

use App\Modules\BaseModules\v1\Role\Contracts\RoleServiceInterface;
use Illuminate\Support\Facades\Facade;

class RoleFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return RoleServiceInterface::class;
    }
}
