<?php

namespace App\Modules\BaseModules\v1\Designation\Repositories;

use App\Modules\BaseModules\v1\Designation\Contracts\DesignationRepositoryInterface;
use App\Modules\BaseModules\v1\Designation\Models\Designation;
use App\Support\Crud\BaseRepository;

class DesignationRepository extends BaseRepository implements DesignationRepositoryInterface
{
    protected string $model = Designation::class;

    protected array $with = [];
}
