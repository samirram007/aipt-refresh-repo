<?php

namespace App\Modules\BaseModules\v1\Role\Facades;

use App\Modules\BaseModules\v1\Role\Contracts\RoleRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class RoleRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return RoleRepositoryInterface::class;
    }
}
