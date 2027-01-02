<?php

namespace App\Modules\BaseModules\v1\Holiday\Facades;

use App\Modules\BaseModules\v1\Holiday\Contracts\HolidayServiceInterface;
use Illuminate\Support\Facades\Facade;

class HolidayFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return HolidayServiceInterface::class;
    }
}
