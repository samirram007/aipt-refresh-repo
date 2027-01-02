<?php

namespace App\Modules\CentralModule\v1\Country\Facades;

use App\Modules\CentralModule\v1\Country\Contracts\CountryServiceInterface;
use Illuminate\Support\Facades\Facade;

class CountryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CountryServiceInterface::class;
    }
}
