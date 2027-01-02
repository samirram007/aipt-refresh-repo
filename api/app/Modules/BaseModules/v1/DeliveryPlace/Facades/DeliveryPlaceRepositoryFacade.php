<?php

namespace App\Modules\BaseModules\v1\DeliveryPlace\Facades;

use App\Modules\BaseModules\v1\DeliveryPlace\Contracts\DeliveryPlaceRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class DeliveryPlaceRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DeliveryPlaceRepositoryInterface::class;
    }
}
