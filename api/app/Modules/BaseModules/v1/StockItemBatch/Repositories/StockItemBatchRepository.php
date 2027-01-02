<?php

namespace App\Modules\BaseModules\v1\StockItemBatch\Repositories;

use App\Modules\BaseModules\v1\StockItemBatch\Contracts\StockItemBatchRepositoryInterface;
use App\Modules\BaseModules\v1\StockItemBatch\Models\StockItemBatch;
use App\Support\Crud\BaseRepository;

class StockItemBatchRepository extends BaseRepository implements StockItemBatchRepositoryInterface
{
    protected string $model = StockItemBatch::class;

    protected array $with = [];
}
