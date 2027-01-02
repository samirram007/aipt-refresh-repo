<?php

namespace App\Modules\BaseModules\v1\DeliveryVehicle\Facades;

use App\Modules\BaseModules\v1\DeliveryVehicle\Contracts\DeliveryVehicleRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class DeliveryVehicleRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DeliveryVehicleRepositoryInterface::class;
    }
}
