<?php

namespace App\Modules\BaseModules\v1\Role\Repositories;

use App\Modules\BaseModules\v1\Role\Contracts\RoleRepositoryInterface;
use App\Modules\BaseModules\v1\Role\Models\Role;
use App\Support\Crud\BaseRepository;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    protected string $model = Role::class;

    protected array $with = [
        'permissions.feature.module',
    ];
}
