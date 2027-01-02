<?php

namespace App\Modules\BaseModules\v1\DeliveryRoute\Facades;

use App\Modules\BaseModules\v1\DeliveryRoute\Contracts\DeliveryRouteServiceInterface;
use Illuminate\Support\Facades\Facade;

class DeliveryRouteFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DeliveryRouteServiceInterface::class;
    }
}
