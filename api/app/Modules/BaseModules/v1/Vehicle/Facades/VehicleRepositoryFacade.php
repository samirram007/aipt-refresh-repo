<?php

namespace App\Modules\BaseModules\v1\Vehicle\Facades;

use App\Modules\BaseModules\v1\Vehicle\Contracts\VehicleRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class VehicleRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return VehicleRepositoryInterface::class;
    }
}
