<?php

namespace App\Modules\CentralModule\v1\State\Facades;

use App\Modules\CentralModule\v1\State\Contracts\StateServiceInterface;
use Illuminate\Support\Facades\Facade;

class StateFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return StateServiceInterface::class;
    }
}
