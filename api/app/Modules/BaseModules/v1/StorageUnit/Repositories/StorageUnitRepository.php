<?php

namespace App\Modules\BaseModules\v1\StorageUnit\Repositories;

use App\Modules\BaseModules\v1\StorageUnit\Contracts\StorageUnitRepositoryInterface;
use App\Modules\BaseModules\v1\StorageUnit\Models\StorageUnit;
use App\Support\Crud\BaseRepository;

class StorageUnitRepository extends BaseRepository implements StorageUnitRepositoryInterface
{
    protected string $model = StorageUnit::class;

    protected array $with = [
        'parent',
        'capacity_unit',
        'address',
    ];
}
