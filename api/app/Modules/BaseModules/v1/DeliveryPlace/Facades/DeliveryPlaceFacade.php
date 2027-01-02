<?php

namespace App\Modules\BaseModules\v1\DeliveryPlace\Facades;

use App\Modules\BaseModules\v1\DeliveryPlace\Contracts\DeliveryPlaceServiceInterface;
use Illuminate\Support\Facades\Facade;

class DeliveryPlaceFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DeliveryPlaceServiceInterface::class;
    }
}
