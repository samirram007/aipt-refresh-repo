<?php

namespace App\Modules\BaseModules\v1\StockItemPrice\Repositories;

use App\Modules\BaseModules\v1\StockItemPrice\Contracts\StockItemPriceRepositoryInterface;
use App\Modules\BaseModules\v1\StockItemPrice\Models\StockItemPrice;
use App\Support\Crud\BaseRepository;

class StockItemPriceRepository extends BaseRepository implements StockItemPriceRepositoryInterface
{
    protected string $model = StockItemPrice::class;

    protected array $with = [];
}
