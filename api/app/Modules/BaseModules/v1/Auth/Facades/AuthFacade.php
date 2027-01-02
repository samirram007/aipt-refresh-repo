<?php

namespace App\Modules\BaseModules\v1\Auth\Facades;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthServiceInterface;
use Illuminate\Support\Facades\Facade;

class AuthFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AuthServiceInterface::class;
    }
}
