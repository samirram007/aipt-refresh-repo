<?php

namespace App\Modules\BaseModules\v1\DistributorBook\Facades;

use App\Modules\BaseModules\v1\DistributorBook\Contracts\DistributorBookServiceInterface;
use Illuminate\Support\Facades\Facade;

class DistributorBookFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DistributorBookServiceInterface::class;
    }
}
