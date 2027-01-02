<?php

namespace App\Modules\BaseModules\v1\Distributor\Facades;

use App\Modules\BaseModules\v1\Distributor\Contracts\DistributorRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class DistributorRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DistributorRepositoryInterface::class;
    }
}
