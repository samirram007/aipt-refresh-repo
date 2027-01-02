<?php

namespace App\Modules\BaseModules\v1\CostCenter\Facades;

use App\Modules\BaseModules\v1\CostCenter\Contracts\CostCenterServiceInterface;
use Illuminate\Support\Facades\Facade;

class CostCenterFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CostCenterServiceInterface::class;
    }
}
