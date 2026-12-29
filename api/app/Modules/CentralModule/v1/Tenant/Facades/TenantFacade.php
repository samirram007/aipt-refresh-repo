<?php

namespace App\Modules\CentralModule\v1\Tenant\Facades;

use App\Modules\CentralModule\v1\Tenant\Contracts\TenantServiceInterface;
use Illuminate\Support\Facades\Facade;

class TenantFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TenantServiceInterface::class;
    }
}
