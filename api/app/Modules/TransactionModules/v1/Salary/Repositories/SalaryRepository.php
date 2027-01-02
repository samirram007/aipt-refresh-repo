<?php

namespace App\Modules\TransactionModules\v1\Salary\Repositories;

use App\Modules\TransactionModules\v1\Salary\Contracts\SalaryRepositoryInterface;
use App\Modules\TransactionModules\v1\Salary\Models\Salary;
use App\Support\Crud\BaseRepository;

class SalaryRepository extends BaseRepository implements SalaryRepositoryInterface
{
    protected string $model = Salary::class;

    protected array $with = [];
}
