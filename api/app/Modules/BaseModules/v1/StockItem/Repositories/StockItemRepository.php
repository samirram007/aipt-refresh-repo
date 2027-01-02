<?php

namespace App\Modules\BaseModules\v1\StockItem\Repositories;

use App\Modules\BaseModules\v1\StockItem\Contracts\StockItemRepositoryInterface;
use App\Modules\BaseModules\v1\StockItem\Models\StockItem;
use App\Support\Crud\BaseRepository;

class StockItemRepository extends BaseRepository implements StockItemRepositoryInterface
{
    protected string $model = StockItem::class;

    protected array $with = [
        'storage_unit',
        'alternate_storage_unit',
    ];
}
