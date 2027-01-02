<?php

namespace App\Modules\BaseModules\v1\TestItem\Repositories;

use App\Modules\BaseModules\v1\TestItem\Contracts\TestItemRepositoryInterface;
use App\Modules\BaseModules\v1\TestItem\Models\TestItem;
use App\Support\Crud\BaseRepository;

class TestItemRepository extends BaseRepository implements TestItemRepositoryInterface
{
    protected string $model = TestItem::class;

    protected array $with = [];
}
