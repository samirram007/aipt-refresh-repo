<?php

namespace App\Modules\TransactionModules\v1\ERP\Facades;

use App\Modules\TransactionModules\v1\ERP\Services\ProductService;
use Illuminate\Support\Facades\Facade;

class ProductFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ProductService::class;
    }
}
