<?php

namespace App\Modules\BaseModules\v1\UserRole\Repositories;

use App\Modules\BaseModules\v1\UserRole\Contracts\UserRoleRepositoryInterface;
use App\Modules\BaseModules\v1\UserRole\Models\UserRole;
use App\Support\Crud\BaseRepository;

class UserRoleRepository extends BaseRepository implements UserRoleRepositoryInterface
{
    protected string $model = UserRole::class;

    protected array $with = [
        'user',
        'role',
    ];
}
