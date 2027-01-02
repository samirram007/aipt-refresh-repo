<?php

namespace App\Modules\BaseModules\v1\Auth;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthInterface;
use Illuminate\Support\Facades\Facade;

class AuthFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AuthInterface::class;
    }
}
