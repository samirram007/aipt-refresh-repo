<?php

namespace App\Modules\TransactionModules\v1\ERP\Facades;

use App\Modules\TransactionModules\v1\ERP\Contracts\ERPRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class ERPRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ERPRepositoryInterface::class;
    }
}
