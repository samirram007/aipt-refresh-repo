<?php

namespace App\Modules\BaseModules\v1\StockSummary\Repositories;

use App\Modules\BaseModules\v1\StockSummary\Contracts\StockSummaryRepositoryInterface;
use App\Modules\BaseModules\v1\StockSummary\Models\StockSummary;
use App\Support\Crud\BaseRepository;

class StockSummaryRepository extends BaseRepository implements StockSummaryRepositoryInterface
{
    protected string $model = StockSummary::class;

    protected array $with = [];
}
