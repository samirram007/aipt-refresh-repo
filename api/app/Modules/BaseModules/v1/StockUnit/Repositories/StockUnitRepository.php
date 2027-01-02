<?php

namespace App\Modules\BaseModules\v1\StockUnit\Repositories;

use App\Modules\BaseModules\v1\StockUnit\Contracts\StockUnitRepositoryInterface;
use App\Modules\BaseModules\v1\StockUnit\Models\StockUnit;
use App\Support\Crud\BaseRepository;

class StockUnitRepository extends BaseRepository implements StockUnitRepositoryInterface
{
    protected string $model = StockUnit::class;

    protected array $with = [
        'primary_stock_unit',
        'secondary_stock_unit',
        'unique_quantity_code',
    ];
}
