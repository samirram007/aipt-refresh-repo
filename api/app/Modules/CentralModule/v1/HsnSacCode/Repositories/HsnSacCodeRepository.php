<?php

namespace App\Modules\CentralModule\v1\HsnSacCode\Repositories;

use App\Modules\CentralModule\v1\HsnSacCode\Models\HsnSacCode;
use App\Support\Crud\BaseRepository;

class HsnSacCodeRepository extends BaseRepository
{
    protected string $model = HsnSacCode::class;

    protected array $with = [];
}
