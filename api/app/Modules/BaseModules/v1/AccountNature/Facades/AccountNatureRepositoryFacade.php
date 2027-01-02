<?php

namespace App\Modules\BaseModules\v1\AccountNature\Facades;

use App\Modules\BaseModules\v1\AccountNature\Contracts\AccountNatureRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class AccountNatureRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AccountNatureRepositoryInterface::class;
    }
}
