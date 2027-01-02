<?php

namespace App\Modules\BaseModules\v1\Freight\Facades;

use App\Modules\BaseModules\v1\Freight\Contracts\FreightServiceInterface;
use Illuminate\Support\Facades\Facade;

class FreightFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return FreightServiceInterface::class;
    }
}
