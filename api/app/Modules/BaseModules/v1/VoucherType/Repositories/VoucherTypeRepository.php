<?php

namespace App\Modules\BaseModules\v1\VoucherType\Repositories;

use App\Modules\BaseModules\v1\VoucherType\Contracts\VoucherTypeRepositoryInterface;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use App\Support\Crud\BaseRepository;

class VoucherTypeRepository extends BaseRepository implements VoucherTypeRepositoryInterface
{
    protected string $model = VoucherType::class;

    protected array $with = [
        'voucher_category',
        'classificationGroup',
    ];
}
