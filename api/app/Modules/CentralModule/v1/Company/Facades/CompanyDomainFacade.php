<?php

namespace App\Modules\CentralModule\v1\Company\Facades;

use App\Modules\CentralModule\v1\Company\Services\CompanyDomainService;
use Illuminate\Support\Facades\Facade;

class CompanyDomainFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CompanyDomainService::class;
    }
}
