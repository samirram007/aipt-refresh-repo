<?php

namespace App\Modules\BaseModules\v1\Module\Facades;

use App\Modules\BaseModules\v1\Module\Contracts\ModuleServiceInterface;
use Illuminate\Support\Facades\Facade;

class ModuleFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ModuleServiceInterface::class;
    }
}
