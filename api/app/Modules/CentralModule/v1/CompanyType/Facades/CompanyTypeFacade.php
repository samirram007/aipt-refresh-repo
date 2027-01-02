<?php

namespace App\Modules\CentralModule\v1\CompanyType\Facades;

use App\Modules\CentralModule\v1\CompanyType\Contracts\CompanyTypeServiceInterface;
use Illuminate\Support\Facades\Facade;

class CompanyTypeFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CompanyTypeServiceInterface::class;
    }
}
