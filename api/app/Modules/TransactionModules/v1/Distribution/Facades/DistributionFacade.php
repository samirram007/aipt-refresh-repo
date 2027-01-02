<?php

namespace App\Modules\TransactionModules\v1\Distribution\Facades;

use App\Modules\TransactionModules\v1\Distribution\Contracts\DistributionServiceInterface;
use Illuminate\Support\Facades\Facade;

class DistributionFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DistributionServiceInterface::class;
    }
}
