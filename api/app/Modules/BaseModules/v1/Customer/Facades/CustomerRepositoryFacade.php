<?php

namespace App\Modules\BaseModules\v1\Customer\Facades;

use App\Modules\BaseModules\v1\Customer\Contracts\CustomerRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class CustomerRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CustomerRepositoryInterface::class;
    }
}
