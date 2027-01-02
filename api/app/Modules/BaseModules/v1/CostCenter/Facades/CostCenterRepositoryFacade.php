<?php

namespace App\Modules\BaseModules\v1\CostCenter\Facades;

use App\Modules\BaseModules\v1\CostCenter\Contracts\CostCenterRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class CostCenterRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CostCenterRepositoryInterface::class;
    }
}
