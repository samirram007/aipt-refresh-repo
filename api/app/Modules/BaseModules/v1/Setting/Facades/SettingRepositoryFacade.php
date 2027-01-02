<?php

namespace App\Modules\BaseModules\v1\Setting\Facades;

use App\Modules\BaseModules\v1\Setting\Contracts\SettingRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class SettingRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SettingRepositoryInterface::class;
    }
}
