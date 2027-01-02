<?php

namespace App\Modules\BaseModules\v1\TestItem\Facades;

use App\Modules\BaseModules\v1\TestItem\Contracts\TestItemRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class TestItemRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TestItemRepositoryInterface::class;
    }
}
