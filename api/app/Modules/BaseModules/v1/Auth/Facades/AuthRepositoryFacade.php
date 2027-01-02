<?php

namespace App\Modules\BaseModules\v1\Auth\Facades;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class AuthRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AuthRepositoryInterface::class;
    }
}
