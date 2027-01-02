<?php

namespace App\Modules\BaseModules\v1\Customer\Facades;

use App\Modules\BaseModules\v1\Customer\Contracts\CustomerServiceInterface;
use Illuminate\Support\Facades\Facade;

class CustomerFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CustomerServiceInterface::class;
    }
}
