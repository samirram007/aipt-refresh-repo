<?php

namespace App\Modules\BaseModules\v1\User\Facades;

use App\Modules\BaseModules\v1\User\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class UserRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return UserRepositoryInterface::class;
    }
}
