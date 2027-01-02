<?php

namespace App\Modules\TransactionModules\v1\VoucherDispatchDetail\Repositories;

use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Contracts\VoucherDispatchDetailRepositoryInterface;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Models\VoucherDispatchDetail;
use App\Support\Crud\BaseRepository;

class VoucherDispatchDetailRepository extends BaseRepository implements VoucherDispatchDetailRepositoryInterface
{
    protected string $model = VoucherDispatchDetail::class;

    protected array $with = [];
}
