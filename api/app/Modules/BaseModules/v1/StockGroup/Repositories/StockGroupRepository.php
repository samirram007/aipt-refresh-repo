<?php

namespace App\Modules\BaseModules\v1\StockGroup\Repositories;

use App\Modules\BaseModules\v1\StockGroup\Contracts\StockGroupRepositoryInterface;
use App\Modules\BaseModules\v1\StockGroup\Models\StockGroup;
use App\Support\Crud\BaseRepository;

class StockGroupRepository extends BaseRepository implements StockGroupRepositoryInterface
{
    protected string $model = StockGroup::class;

    protected array $with = [
        'parent',
    ];
}
