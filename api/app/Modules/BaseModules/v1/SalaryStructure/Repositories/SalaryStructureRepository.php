<?php

namespace App\Modules\BaseModules\v1\SalaryStructure\Repositories;

use App\Modules\BaseModules\v1\SalaryStructure\Contracts\SalaryStructureRepositoryInterface;
use App\Modules\BaseModules\v1\SalaryStructure\Models\SalaryStructure;
use App\Support\Crud\BaseRepository;

class SalaryStructureRepository extends BaseRepository implements SalaryStructureRepositoryInterface
{
    protected string $model = SalaryStructure::class;

    protected array $with = [];
}
