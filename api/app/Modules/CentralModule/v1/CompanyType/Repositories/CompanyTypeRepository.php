<?php

namespace App\Modules\CentralModule\v1\CompanyType\Repositories;

use App\Modules\CentralModule\v1\CompanyType\Models\CompanyType;
use App\Support\Crud\BaseRepository;

class CompanyTypeRepository extends BaseRepository
{
    protected string $model = CompanyType::class;

    protected array $with = ['companies'];
}
