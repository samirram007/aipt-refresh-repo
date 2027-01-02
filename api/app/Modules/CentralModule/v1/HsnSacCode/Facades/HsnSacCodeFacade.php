<?php

namespace App\Modules\CentralModule\v1\HsnSacCode\Facades;

use App\Modules\CentralModule\v1\HsnSacCode\Contracts\HsnSacCodeServiceInterface;
use Illuminate\Support\Facades\Facade;

class HsnSacCodeFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return HsnSacCodeServiceInterface::class;
    }
}
