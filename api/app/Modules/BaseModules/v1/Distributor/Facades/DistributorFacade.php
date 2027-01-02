<?php

namespace App\Modules\BaseModules\v1\Distributor\Facades;

use App\Modules\BaseModules\v1\Distributor\Contracts\DistributorServiceInterface;
use Illuminate\Support\Facades\Facade;

class DistributorFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DistributorServiceInterface::class;
    }
}
