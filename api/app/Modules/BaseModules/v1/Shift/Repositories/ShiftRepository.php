<?php

namespace App\Modules\BaseModules\v1\Shift\Repositories;

use App\Modules\BaseModules\v1\Shift\Contracts\ShiftRepositoryInterface;
use App\Modules\BaseModules\v1\Shift\Models\Shift;
use App\Support\Crud\BaseRepository;

class ShiftRepository extends BaseRepository implements ShiftRepositoryInterface
{
    protected string $model = Shift::class;

    protected array $with = [];
}
