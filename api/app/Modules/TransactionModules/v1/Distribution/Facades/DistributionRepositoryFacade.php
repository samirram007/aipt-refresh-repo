<?php

namespace App\Modules\TransactionModules\v1\Distribution\Facades;

use App\Modules\TransactionModules\v1\Distribution\Contracts\DistributionRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class DistributionRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DistributionRepositoryInterface::class;
    }
}
