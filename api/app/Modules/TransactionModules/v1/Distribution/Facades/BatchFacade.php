<?php

namespace App\Modules\TransactionModules\v1\Distribution\Facades;

use App\Modules\TransactionModules\v1\Distribution\Services\BatchService;
use Illuminate\Support\Facades\Facade;

class BatchFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return BatchService::class;
    }
}
