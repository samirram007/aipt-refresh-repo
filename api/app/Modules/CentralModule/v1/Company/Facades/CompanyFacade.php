<?php

namespace App\Modules\CentralModule\v1\Company\Facades;

use Illuminate\Support\Facades\Facade;

class CompanyFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return CompanyServiceInterface::class;
    }
}
