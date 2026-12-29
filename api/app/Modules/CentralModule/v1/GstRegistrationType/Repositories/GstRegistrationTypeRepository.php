<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Repositories;

use App\Modules\CentralModule\v1\GstRegistrationType\Models\GstRegistrationType;
use App\Support\Crud\BaseRepository;

class GstRegistrationTypeRepository extends BaseRepository
{
    protected string $model = GstRegistrationType::class;

    protected array $with = [];
}
