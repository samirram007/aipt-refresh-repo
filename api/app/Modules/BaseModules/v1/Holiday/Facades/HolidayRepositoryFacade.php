<?php

namespace App\Modules\BaseModules\v1\Holiday\Facades;

use App\Modules\BaseModules\v1\Holiday\Contracts\HolidayRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class HolidayRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return HolidayRepositoryInterface::class;
    }
}
