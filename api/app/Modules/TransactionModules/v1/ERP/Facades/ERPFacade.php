<?php

namespace App\Modules\TransactionModules\v1\ERP\Facades;

use App\Modules\TransactionModules\v1\ERP\Contracts\ERPServiceInterface;
use Illuminate\Support\Facades\Facade;

class ERPFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ERPServiceInterface::class;
    }
}
