<?php

namespace App\Modules\TransactionModules\v1\Distribution\Facades;

use App\Modules\TransactionModules\v1\Distribution\Services\PricingService;
use Illuminate\Support\Facades\Facade;

class PricingFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PricingService::class;
    }
}
