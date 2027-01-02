<?php

namespace App\Modules\BaseModules\v1\TestItem\Facades;

use App\Modules\BaseModules\v1\TestItem\Contracts\TestItemServiceInterface;
use Illuminate\Support\Facades\Facade;

class TestItemFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TestItemServiceInterface::class;
    }
}
