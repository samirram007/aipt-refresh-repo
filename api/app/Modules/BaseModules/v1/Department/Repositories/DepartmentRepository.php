<?php

namespace App\Modules\BaseModules\v1\Department\Repositories;

use App\Modules\BaseModules\v1\Department\Contracts\DepartmentRepositoryInterface;
use App\Modules\BaseModules\v1\Department\Models\Department;
use App\Support\Crud\BaseRepository;

class DepartmentRepository extends BaseRepository implements DepartmentRepositoryInterface
{
    protected string $model = Department::class;

    protected array $with = [];
}
