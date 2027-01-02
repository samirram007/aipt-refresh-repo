<?php

namespace App\Modules\BaseModules\v1\DayBook\Facades;

use App\Modules\BaseModules\v1\DayBook\Contracts\DayBookRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class DayBookRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DayBookRepositoryInterface::class;
    }
}
