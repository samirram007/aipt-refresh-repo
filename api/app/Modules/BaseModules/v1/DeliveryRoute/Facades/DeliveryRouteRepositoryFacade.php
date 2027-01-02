<?php

namespace App\Modules\BaseModules\v1\DeliveryRoute\Facades;

use App\Modules\BaseModules\v1\DeliveryRoute\Contracts\DeliveryRouteRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class DeliveryRouteRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DeliveryRouteRepositoryInterface::class;
    }
}
