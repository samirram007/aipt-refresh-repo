<?php

namespace App\Modules\BaseModules\v1\Module\Facades;

use App\Modules\BaseModules\v1\Module\Contracts\ModuleRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class ModuleRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ModuleRepositoryInterface::class;
    }
}
