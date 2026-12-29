<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Repositories;

use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
use App\Support\Crud\BaseRepository;

class AppModuleFeatureRepository extends BaseRepository
{
    protected string $model = AppModuleFeature::class;

    protected array $with = ['module'];
}
