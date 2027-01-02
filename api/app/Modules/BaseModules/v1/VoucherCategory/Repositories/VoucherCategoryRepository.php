<?php

namespace App\Modules\BaseModules\v1\VoucherCategory\Repositories;

use App\Modules\BaseModules\v1\VoucherCategory\Contracts\VoucherCategoryRepositoryInterface;
use App\Modules\BaseModules\v1\VoucherCategory\Models\VoucherCategory;
use App\Support\Crud\BaseRepository;

class VoucherCategoryRepository extends BaseRepository implements VoucherCategoryRepositoryInterface
{
    protected string $model = VoucherCategory::class;

    protected array $with = [
        'voucher_types',
    ];
}
