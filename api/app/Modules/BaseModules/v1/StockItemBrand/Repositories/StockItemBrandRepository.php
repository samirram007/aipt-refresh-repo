<?php

namespace App\Modules\BaseModules\v1\StockItemBrand\Repositories;

use App\Modules\BaseModules\v1\StockItemBrand\Contracts\StockItemBrandRepositoryInterface;
use App\Modules\BaseModules\v1\StockItemBrand\Models\StockItemBrand;
use App\Support\Crud\BaseRepository;

class StockItemBrandRepository extends BaseRepository implements StockItemBrandRepositoryInterface
{
    protected string $model = StockItemBrand::class;

    protected array $with = [];
}
