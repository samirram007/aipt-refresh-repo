<?php

namespace App\Modules\CentralModule\v1\Tenant\Facades;

use App\Modules\CentralModule\v1\Tenant\Contracts\TenantAuthServiceInterface;
use Illuminate\Support\Facades\Facade;

class TenantAuthFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TenantAuthServiceInterface::class;
    }
}
