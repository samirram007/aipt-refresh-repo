<?php

namespace App\Modules\BaseModules\v1\Module\Repositories;

use App\Modules\BaseModules\v1\Module\Contracts\ModuleRepositoryInterface;
use App\Modules\BaseModules\v1\Module\Models\Module;
use App\Support\Crud\BaseRepository;

class ModuleRepository extends BaseRepository implements ModuleRepositoryInterface
{
    protected string $model = Module::class;

    protected array $with = [];
}
