<?php

namespace App\Modules\CentralModule\v1\Platform\Facades;

use App\Modules\CentralModule\v1\Platform\Services\PlatformUserService;
use Illuminate\Support\Facades\Facade;

class PlatformUserFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PlatformUserService::class;
    }
}
