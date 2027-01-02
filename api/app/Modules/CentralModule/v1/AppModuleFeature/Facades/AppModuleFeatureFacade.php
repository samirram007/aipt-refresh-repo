<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Facades;

use App\Modules\CentralModule\v1\AppModuleFeature\Contracts\AppModuleFeatureServiceInterface;
use Illuminate\Support\Facades\Facade;

class AppModuleFeatureFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AppModuleFeatureServiceInterface::class;
    }
}
