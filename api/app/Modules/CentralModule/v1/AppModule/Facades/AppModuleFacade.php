<?php

namespace App\Modules\CentralModule\v1\AppModule\Facades;

use App\Modules\CentralModule\v1\AppModule\Contracts\AppModuleServiceInterface;
use Illuminate\Support\Facades\Facade;

class AppModuleFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AppModuleServiceInterface::class;
    }
}
