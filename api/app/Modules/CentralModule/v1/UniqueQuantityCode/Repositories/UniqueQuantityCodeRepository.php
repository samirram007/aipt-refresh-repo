<?php

namespace App\Modules\CentralModule\v1\UniqueQuantityCode\Repositories;

use App\Modules\CentralModule\v1\UniqueQuantityCode\Models\UniqueQuantityCode;
use App\Support\Crud\BaseRepository;

class UniqueQuantityCodeRepository extends BaseRepository
{
    protected string $model = UniqueQuantityCode::class;

    protected array $with = [];
}
