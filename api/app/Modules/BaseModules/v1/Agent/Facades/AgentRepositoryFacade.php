<?php

namespace App\Modules\BaseModules\v1\Agent\Facades;

use App\Modules\BaseModules\v1\Agent\Contracts\AgentRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class AgentRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AgentRepositoryInterface::class;
    }
}
