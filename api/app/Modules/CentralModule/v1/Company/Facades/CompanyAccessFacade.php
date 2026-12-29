<?php

namespace App\Modules\CentralModule\v1\Company\Facades;

use App\Modules\CentralModule\v1\Company\Services\CompanyAccessService;
use Illuminate\Support\Facades\Facade;

class CompanyAccessFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CompanyAccessService::class;
    }
}
