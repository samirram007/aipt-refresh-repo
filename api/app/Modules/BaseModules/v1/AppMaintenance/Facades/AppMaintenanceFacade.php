<?php

namespace App\Modules\BaseModules\v1\AppMaintenance\Facades;

use App\Modules\BaseModules\v1\AppMaintenance\Contracts\AppMaintenanceServiceInterface;
use Illuminate\Support\Facades\Facade;

class AppMaintenanceFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AppMaintenanceServiceInterface::class;
    }
}
