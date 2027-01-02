<?php

namespace App\Modules\BaseModules\v1\CostCenter\Repositories;

use App\Modules\BaseModules\v1\CostCenter\Contracts\CostCenterRepositoryInterface;
use App\Modules\BaseModules\v1\CostCenter\Models\CostCenter;
use App\Support\Crud\BaseRepository;

class CostCenterRepository extends BaseRepository implements CostCenterRepositoryInterface
{
    protected string $model = CostCenter::class;

    protected array $with = [];
}
