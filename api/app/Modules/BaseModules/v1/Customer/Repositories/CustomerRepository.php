<?php

namespace App\Modules\BaseModules\v1\Customer\Repositories;

use App\Modules\BaseModules\v1\Customer\Contracts\CustomerRepositoryInterface;
use App\Modules\BaseModules\v1\Customer\Models\Customer;
use App\Support\Crud\BaseRepository;

class CustomerRepository extends BaseRepository implements CustomerRepositoryInterface
{
    protected string $model = Customer::class;

    protected array $with = [];
}
