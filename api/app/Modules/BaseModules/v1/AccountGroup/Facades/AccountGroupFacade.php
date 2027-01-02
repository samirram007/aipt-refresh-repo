<?php

namespace App\Modules\BaseModules\v1\AccountGroup\Facades;

use App\Modules\BaseModules\v1\AccountGroup\Contracts\AccountGroupServiceInterface;
use Illuminate\Support\Facades\Facade;

class AccountGroupFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AccountGroupServiceInterface::class;
    }
}
