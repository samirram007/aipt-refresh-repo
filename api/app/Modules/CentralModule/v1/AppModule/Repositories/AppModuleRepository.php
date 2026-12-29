<?php

namespace App\Modules\CentralModule\v1\AppModule\Repositories;

use App\Modules\CentralModule\v1\AppModule\Models\AppModule;
use App\Support\Crud\BaseRepository;

class AppModuleRepository extends BaseRepository
{
    protected string $model = AppModule::class;

    protected array $with = ['app_module_features'];
}
