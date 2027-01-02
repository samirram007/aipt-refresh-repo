<?php

namespace App\Modules\BaseModules\v1\CostCategory\Facades;

use App\Modules\BaseModules\v1\CostCategory\Contracts\CostCategoryServiceInterface;
use Illuminate\Support\Facades\Facade;

class CostCategoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CostCategoryServiceInterface::class;
    }
}
