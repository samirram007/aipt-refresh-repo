<?php

namespace App\Modules\TransactionModules\v1\Taxation\Facades;

use App\Modules\TransactionModules\v1\Taxation\Services\TdsTcsService;
use Illuminate\Support\Facades\Facade;

class TdsTcsFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TdsTcsService::class;
    }
}
