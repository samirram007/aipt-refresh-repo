<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Facades;

use App\Modules\CentralModule\v1\GstRegistrationType\Contracts\GstRegistrationTypeServiceInterface;
use Illuminate\Support\Facades\Facade;

class GstRegistrationTypeFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GstRegistrationTypeServiceInterface::class;
    }
}
