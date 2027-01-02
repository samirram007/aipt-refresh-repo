<?php

namespace App\Modules\BaseModules\v1\StockItemSerial\Repositories;

use App\Modules\BaseModules\v1\StockItemSerial\Contracts\StockItemSerialRepositoryInterface;
use App\Modules\BaseModules\v1\StockItemSerial\Models\StockItemSerial;
use App\Support\Crud\BaseRepository;

class StockItemSerialRepository extends BaseRepository implements StockItemSerialRepositoryInterface
{
    protected string $model = StockItemSerial::class;

    protected array $with = [];
}
