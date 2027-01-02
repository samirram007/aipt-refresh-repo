<?php

namespace App\Modules\BaseModules\v1\AccountGroup\Facades;

use App\Modules\BaseModules\v1\AccountGroup\Contracts\AccountGroupRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class AccountGroupRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AccountGroupRepositoryInterface::class;
    }
}
