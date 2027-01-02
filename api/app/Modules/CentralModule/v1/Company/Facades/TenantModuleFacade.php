<?php

namespace App\Modules\CentralModule\v1\Company\Facades;

use App\Modules\CentralModule\v1\Company\Services\TenantModuleService;
use Illuminate\Support\Facades\Facade;

class TenantModuleFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TenantModuleService::class;
    }
}
