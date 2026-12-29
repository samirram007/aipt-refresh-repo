<?php

namespace App\Modules\CentralModule\v1\Currency\Repositories;

use App\Modules\CentralModule\v1\Currency\Models\Currency;
use App\Support\Crud\BaseRepository;

class CurrencyRepository extends BaseRepository
{
    protected string $model = Currency::class;

    protected array $with = [];
}
