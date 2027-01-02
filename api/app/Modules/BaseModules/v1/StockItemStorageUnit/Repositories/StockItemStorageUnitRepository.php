<?php

namespace App\Modules\BaseModules\v1\StockItemStorageUnit\Repositories;

use App\Modules\BaseModules\v1\StockItemStorageUnit\Contracts\StockItemStorageUnitRepositoryInterface;
use App\Modules\BaseModules\v1\StockItemStorageUnit\Models\StockItemStorageUnit;
use App\Support\Crud\BaseRepository;

class StockItemStorageUnitRepository extends BaseRepository implements StockItemStorageUnitRepositoryInterface
{
    protected string $model = StockItemStorageUnit::class;

    protected array $with = [];
}
