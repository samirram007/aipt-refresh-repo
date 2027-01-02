<?php

namespace App\Modules\BaseModules\v1\Freight\Repositories;

use App\Modules\BaseModules\v1\Freight\Contracts\FreightRepositoryInterface;
use App\Modules\BaseModules\v1\Freight\Models\Freight;
use App\Support\Crud\BaseRepository;

class FreightRepository extends BaseRepository implements FreightRepositoryInterface
{
    protected string $model = Freight::class;

    protected array $with = [];
}
