<?php

namespace App\Modules\BaseModules\v1\AccountNature\Repositories;

use App\Modules\BaseModules\v1\AccountNature\Contracts\AccountNatureRepositoryInterface;
use App\Modules\BaseModules\v1\AccountNature\Models\AccountNature;
use App\Support\Crud\BaseRepository;

class AccountNatureRepository extends BaseRepository implements AccountNatureRepositoryInterface
{
    protected string $model = AccountNature::class;

    protected array $with = [];
}
