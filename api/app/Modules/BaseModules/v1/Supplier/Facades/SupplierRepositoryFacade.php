<?php

namespace App\Modules\BaseModules\v1\Supplier\Facades;

use App\Modules\BaseModules\v1\Supplier\Contracts\SupplierRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class SupplierRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SupplierRepositoryInterface::class;
    }
}
