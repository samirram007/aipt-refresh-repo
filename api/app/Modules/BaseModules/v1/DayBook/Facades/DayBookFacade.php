<?php

namespace App\Modules\BaseModules\v1\DayBook\Facades;

use App\Modules\BaseModules\v1\DayBook\Contracts\DayBookServiceInterface;
use Illuminate\Support\Facades\Facade;

class DayBookFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DayBookServiceInterface::class;
    }
}
