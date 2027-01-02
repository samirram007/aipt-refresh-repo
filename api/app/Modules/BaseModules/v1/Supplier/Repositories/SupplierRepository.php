<?php

namespace App\Modules\BaseModules\v1\Supplier\Repositories;

use App\Modules\BaseModules\v1\Supplier\Contracts\SupplierRepositoryInterface;
use App\Modules\BaseModules\v1\Supplier\Models\Supplier;
use App\Support\Crud\BaseRepository;

class SupplierRepository extends BaseRepository implements SupplierRepositoryInterface
{
    protected string $model = Supplier::class;

    protected array $with = [
        'account_ledger',
        'address',
    ];
}
