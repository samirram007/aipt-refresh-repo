<?php

namespace App\Modules\BaseModules\v1\Vendor\Repositories;

use App\Modules\BaseModules\v1\Vendor\Contracts\VendorRepositoryInterface;
use App\Modules\BaseModules\v1\Vendor\Models\Vendor;
use App\Support\Crud\BaseRepository;

class VendorRepository extends BaseRepository implements VendorRepositoryInterface
{
    protected string $model = Vendor::class;

    protected array $with = [];
}
