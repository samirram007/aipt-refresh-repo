<?php

namespace App\Modules\BaseModules\v1\RolePermission\Repositories;

use App\Modules\BaseModules\v1\RolePermission\Contracts\RolePermissionRepositoryInterface;
use App\Modules\BaseModules\v1\RolePermission\Models\RolePermission;
use App\Support\Crud\BaseRepository;

class RolePermissionRepository extends BaseRepository implements RolePermissionRepositoryInterface
{
    protected string $model = RolePermission::class;

    protected array $with = [
        'role',
        'feature.module',
    ];
}
