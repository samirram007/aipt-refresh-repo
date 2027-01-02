<?php

namespace App\Modules\BaseModules\v1\Freight\Facades;

use App\Modules\BaseModules\v1\Freight\Contracts\FreightRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class FreightRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return FreightRepositoryInterface::class;
    }
}
