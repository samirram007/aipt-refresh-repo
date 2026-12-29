<?php

namespace App\Modules\CentralModule\v1\Tenant\Facades;

use App\Modules\CentralModule\v1\Tenant\Contracts\TenantDomainServiceInterface;
use Illuminate\Support\Facades\Facade;

class TenantDomainFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TenantDomainServiceInterface::class;
    }
}
