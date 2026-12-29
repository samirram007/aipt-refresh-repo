<?php

namespace App\Modules\CentralModule\v1\Country\Repositories;

use App\Modules\CentralModule\v1\Country\Models\Country;
use App\Support\Crud\BaseRepository;

class CountryRepository extends BaseRepository
{
    protected string $model = Country::class;

    protected array $with = ['states'];
}
