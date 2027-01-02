<?php

namespace App\Modules\BaseModules\v1\User\Facades;

use App\Modules\BaseModules\v1\User\Contracts\UserServiceInterface;
use Illuminate\Support\Facades\Facade;

class UserFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return UserServiceInterface::class;
    }
}
