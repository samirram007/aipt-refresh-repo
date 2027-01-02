<?php

namespace App\Modules\BaseModules\v1\Distributor\Repositories;

use App\Modules\BaseModules\v1\Distributor\Contracts\DistributorRepositoryInterface;
use App\Modules\BaseModules\v1\Distributor\Models\Distributor;
use App\Support\Crud\BaseRepository;

class DistributorRepository extends BaseRepository implements DistributorRepositoryInterface
{
    protected string $model = Distributor::class;

    protected array $with = [
        'account_ledger',
        'address',
    ];
}
