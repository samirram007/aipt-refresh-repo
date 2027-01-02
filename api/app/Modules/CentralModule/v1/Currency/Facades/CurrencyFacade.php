<?php

namespace App\Modules\CentralModule\v1\Currency\Facades;

use App\Modules\CentralModule\v1\Currency\Contracts\CurrencyServiceInterface;
use Illuminate\Support\Facades\Facade;

class CurrencyFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CurrencyServiceInterface::class;
    }
}
