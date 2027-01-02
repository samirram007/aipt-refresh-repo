<?php

namespace App\Modules\CentralModule\v1\Company\Facades;

use App\Modules\CentralModule\v1\Company\Services\CompanyApplicationService;
use Illuminate\Support\Facades\Facade;

class CompanyApplicationFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CompanyApplicationService::class;
    }
}
