<?php

namespace App\Modules\BaseModules\v1\Agent\Facades;

use App\Modules\BaseModules\v1\Agent\Contracts\AgentServiceInterface;
use Illuminate\Support\Facades\Facade;

class AgentFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AgentServiceInterface::class;
    }
}
