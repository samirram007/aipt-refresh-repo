<?php

namespace App\Modules\BaseModules\v1\User\Repositories;

use App\Modules\BaseModules\v1\User\Contracts\UserRepositoryInterface;
use App\Modules\BaseModules\v1\User\Models\User;
use App\Support\Crud\BaseRepository;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    protected string $model = User::class;

    protected array $with = [];
}
