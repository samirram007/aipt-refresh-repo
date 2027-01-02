<?php

namespace App\Modules\BaseModules\v1\EmployeeGroup\Repositories;

use App\Modules\BaseModules\v1\EmployeeGroup\Contracts\EmployeeGroupRepositoryInterface;
use App\Modules\BaseModules\v1\EmployeeGroup\Models\EmployeeGroup;
use App\Support\Crud\BaseRepository;

class EmployeeGroupRepository extends BaseRepository implements EmployeeGroupRepositoryInterface
{
    protected string $model = EmployeeGroup::class;

    protected array $with = [
        'employees',
    ];
}
