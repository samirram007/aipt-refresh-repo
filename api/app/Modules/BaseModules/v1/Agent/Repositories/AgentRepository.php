<?php

namespace App\Modules\BaseModules\v1\Agent\Repositories;

use App\Modules\BaseModules\v1\Agent\Contracts\AgentRepositoryInterface;
use App\Modules\BaseModules\v1\Agent\Models\Agent;
use App\Support\Crud\BaseRepository;

class AgentRepository extends BaseRepository implements AgentRepositoryInterface
{
    protected string $model = Agent::class;

    protected array $with = [];
}
