<?php

namespace App\Modules\BaseModules\v1\Holiday\Repositories;

use App\Modules\BaseModules\v1\Holiday\Contracts\HolidayRepositoryInterface;
use App\Modules\BaseModules\v1\Holiday\Models\Holiday;
use App\Support\Crud\BaseRepository;

class HolidayRepository extends BaseRepository implements HolidayRepositoryInterface
{
    protected string $model = Holiday::class;

    protected array $with = [];
}
