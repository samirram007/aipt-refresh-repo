<?php

namespace App\Modules\BaseModules\v1\VoucherClassification\Repositories;

use App\Modules\BaseModules\v1\VoucherClassification\Contracts\VoucherClassificationRepositoryInterface;
use App\Modules\BaseModules\v1\VoucherClassification\Models\VoucherClassification;
use App\Support\Crud\BaseRepository;

class VoucherClassificationRepository extends BaseRepository implements VoucherClassificationRepositoryInterface
{
    protected string $model = VoucherClassification::class;

    protected array $with = [
        'voucher_type',
    ];
}
