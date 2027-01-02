<?php

namespace App\Modules\BaseModules\v1\Shift\Facades;

use App\Modules\BaseModules\v1\Shift\Contracts\ShiftRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class ShiftRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ShiftRepositoryInterface::class;
    }
}
