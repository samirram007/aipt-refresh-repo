<?php

namespace App\Modules\BaseModules\v1\DeliveryVehicle\Facades;

use App\Modules\BaseModules\v1\DeliveryVehicle\Contracts\DeliveryVehicleServiceInterface;
use Illuminate\Support\Facades\Facade;

class DeliveryVehicleFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DeliveryVehicleServiceInterface::class;
    }
}
