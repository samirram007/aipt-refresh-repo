<?php

namespace App\Modules\BaseModules\v1\Vehicle\Repositories;

use App\Modules\BaseModules\v1\Vehicle\Contracts\VehicleRepositoryInterface;
use App\Modules\BaseModules\v1\Vehicle\Models\Vehicle;
use App\Support\Crud\BaseRepository;

class VehicleRepository extends BaseRepository implements VehicleRepositoryInterface
{
    protected string $model = Vehicle::class;

    protected array $with = [];
}
