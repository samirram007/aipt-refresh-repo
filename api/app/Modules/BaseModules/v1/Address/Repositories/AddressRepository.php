<?php

namespace App\Modules\BaseModules\v1\Address\Repositories;

use App\Modules\BaseModules\v1\Address\Contracts\AddressRepositoryInterface;
use App\Modules\BaseModules\v1\Address\Models\Address;
use App\Support\Crud\BaseRepository;

class AddressRepository extends BaseRepository implements AddressRepositoryInterface
{
    protected string $model = Address::class;

    protected array $with = [];
}
