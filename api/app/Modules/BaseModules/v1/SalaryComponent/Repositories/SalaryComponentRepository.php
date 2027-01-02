<?php

namespace App\Modules\BaseModules\v1\SalaryComponent\Repositories;

use App\Modules\BaseModules\v1\SalaryComponent\Contracts\SalaryComponentRepositoryInterface;
use App\Modules\BaseModules\v1\SalaryComponent\Models\SalaryComponent;
use App\Support\Crud\BaseRepository;

class SalaryComponentRepository extends BaseRepository implements SalaryComponentRepositoryInterface
{
    protected string $model = SalaryComponent::class;

    protected array $with = [];
}
