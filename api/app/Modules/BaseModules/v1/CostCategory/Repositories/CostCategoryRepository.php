<?php

namespace App\Modules\BaseModules\v1\CostCategory\Repositories;

use App\Modules\BaseModules\v1\CostCategory\Contracts\CostCategoryRepositoryInterface;
use App\Modules\BaseModules\v1\CostCategory\Models\CostCategory;
use App\Support\Crud\BaseRepository;

class CostCategoryRepository extends BaseRepository implements CostCategoryRepositoryInterface
{
    protected string $model = CostCategory::class;

    protected array $with = [];
}
