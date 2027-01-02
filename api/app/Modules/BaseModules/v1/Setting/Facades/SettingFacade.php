<?php

namespace App\Modules\BaseModules\v1\Setting\Facades;

use App\Modules\BaseModules\v1\Setting\Contracts\SettingServiceInterface;
use Illuminate\Support\Facades\Facade;

class SettingFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SettingServiceInterface::class;
    }
}
