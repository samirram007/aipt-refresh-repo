<?php

namespace App\Modules\BaseModules\v1\LeaveType\Repositories;

use App\Modules\BaseModules\v1\LeaveType\Contracts\LeaveTypeRepositoryInterface;
use App\Modules\BaseModules\v1\LeaveType\Models\LeaveType;
use App\Support\Crud\BaseRepository;

class LeaveTypeRepository extends BaseRepository implements LeaveTypeRepositoryInterface
{
    protected string $model = LeaveType::class;

    protected array $with = [];
}
