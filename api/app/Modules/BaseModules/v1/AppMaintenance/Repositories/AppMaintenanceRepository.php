<?php

namespace App\Modules\BaseModules\v1\AppMaintenance\Repositories;

use App\Modules\BaseModules\v1\AppMaintenance\Contracts\AppMaintenanceRepositoryInterface;
use App\Modules\BaseModules\v1\AppMaintenance\Models\AppMaintenance;
use App\Support\Crud\BaseRepository;

class AppMaintenanceRepository extends BaseRepository implements AppMaintenanceRepositoryInterface
{
    protected string $model = AppMaintenance::class;

    protected array $with = [];
}
