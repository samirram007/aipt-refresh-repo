<?php

namespace App\Modules\CentralModule\v1\State\Repositories;

use App\Modules\CentralModule\v1\State\Models\State;
use App\Support\Crud\BaseRepository;

class StateRepository extends BaseRepository
{
    protected string $model = State::class;

    protected array $with = ['country'];
}
