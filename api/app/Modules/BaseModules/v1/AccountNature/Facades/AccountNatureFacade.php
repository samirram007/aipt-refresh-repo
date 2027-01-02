<?php

namespace App\Modules\BaseModules\v1\AccountNature\Facades;

use App\Modules\BaseModules\v1\AccountNature\Contracts\AccountNatureServiceInterface;
use Illuminate\Support\Facades\Facade;

class AccountNatureFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AccountNatureServiceInterface::class;
    }
}
