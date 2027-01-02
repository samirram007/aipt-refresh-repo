<?php

namespace App\Modules\CentralModule\v1\UniqueQuantityCode\Facades;

use App\Modules\CentralModule\v1\UniqueQuantityCode\Contracts\UniqueQuantityCodeServiceInterface;
use Illuminate\Support\Facades\Facade;

class UniqueQuantityCodeFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return UniqueQuantityCodeServiceInterface::class;
    }
}
