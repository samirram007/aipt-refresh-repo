<?php

namespace App\Modules\BaseModules\v1\Employee\Repositories;

use App\Modules\BaseModules\v1\Employee\Contracts\EmployeeRepositoryInterface;
use App\Modules\BaseModules\v1\Employee\Models\Employee;
use App\Support\Crud\BaseRepository;

class EmployeeRepository extends BaseRepository implements EmployeeRepositoryInterface
{
    protected string $model = Employee::class;

    protected array $with = [
        'department',
        'designation',
        'address',
        'user',
        'account_ledger',
        'employee_group',
        'shift',
        'grade',
    ];
}
