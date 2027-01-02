<?php

namespace App\Modules\BaseModules\v1\CostCategory\Facades;

use App\Modules\BaseModules\v1\CostCategory\Contracts\CostCategoryRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class CostCategoryRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CostCategoryRepositoryInterface::class;
    }
}
