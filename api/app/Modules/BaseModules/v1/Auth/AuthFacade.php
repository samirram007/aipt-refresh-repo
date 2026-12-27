<?php

namespace App\Modules\BaseModules\v1\Auth;

use Illuminate\Support\Facades\Facade;

class AuthFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'auth.module.v1';
    }
}
