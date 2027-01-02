<?php

namespace App\Modules\BaseModules\v1\DistributorBook\Facades;

use App\Modules\BaseModules\v1\DistributorBook\Contracts\DistributorBookRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class DistributorBookRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DistributorBookRepositoryInterface::class;
    }
}
