<?php

namespace App\Modules\BaseModules\v1\CostAllocationRule\Repositories;

use App\Modules\BaseModules\v1\CostAllocationRule\Contracts\CostAllocationRuleRepositoryInterface;
use App\Modules\BaseModules\v1\CostAllocationRule\Models\CostAllocationRule;
use App\Support\Crud\BaseRepository;

class CostAllocationRuleRepository extends BaseRepository implements CostAllocationRuleRepositoryInterface
{
    protected string $model = CostAllocationRule::class;

    protected array $with = [];
}
