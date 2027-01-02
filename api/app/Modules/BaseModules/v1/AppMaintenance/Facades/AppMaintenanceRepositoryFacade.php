<?php

namespace App\Modules\BaseModules\v1\AppMaintenance\Facades;

use App\Modules\BaseModules\v1\AppMaintenance\Contracts\AppMaintenanceRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class AppMaintenanceRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AppMaintenanceRepositoryInterface::class;
    }
}
