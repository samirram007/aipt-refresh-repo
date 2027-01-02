<?php

namespace App\Modules\BaseModules\v1\StockCategory\Repositories;

use App\Modules\BaseModules\v1\StockCategory\Contracts\StockCategoryRepositoryInterface;
use App\Modules\BaseModules\v1\StockCategory\Models\StockCategory;
use App\Support\Crud\BaseRepository;

class StockCategoryRepository extends BaseRepository implements StockCategoryRepositoryInterface
{
    protected string $model = StockCategory::class;

    protected array $with = [
        'parent',
    ];
}
