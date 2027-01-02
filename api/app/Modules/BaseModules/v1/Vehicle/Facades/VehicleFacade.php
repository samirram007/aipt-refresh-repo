<?php

namespace App\Modules\BaseModules\v1\Vehicle\Facades;

use App\Modules\BaseModules\v1\Vehicle\Contracts\VehicleServiceInterface;
use Illuminate\Support\Facades\Facade;

class VehicleFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VehicleServiceInterface::class;
    }
}
