<?php

namespace App\Modules\BaseModules\v1\Shift\Facades;

use App\Modules\BaseModules\v1\Shift\Contracts\ShiftServiceInterface;
use Illuminate\Support\Facades\Facade;

class ShiftFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ShiftServiceInterface::class;
    }
}
